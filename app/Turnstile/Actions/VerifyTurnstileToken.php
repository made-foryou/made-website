<?php

declare(strict_types=1);

namespace App\Turnstile\Actions;

use App\Turnstile\Data\TurnstileKeys;
use App\Turnstile\Exceptions\TurnstileUnavailable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Lorisleiva\Actions\Concerns\AsAction;

final class VerifyTurnstileToken
{
    use AsAction;

    /** The field the widget puts its token in. */
    public const string FIELD = 'cf-turnstile-response';

    private const string VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /** Cloudflare makes no longer tokens. */
    private const int TOKEN_MAX = 2048;

    /** The error codes about the request of the site, not about the visitor. */
    private const array SITE_ERRORS = ['missing-input-secret', 'invalid-input-secret', 'bad-request', 'internal-error'];

    /**
     * Whether Cloudflare says a person filled in the form the token came with. Without keys Turnstile is off and every
     * form passes. When Cloudflare cannot answer, or turns down the request of the site, that is reported and the form
     * does not pass: spam stays out, and the visitor can still mail directly.
     */
    public function handle(string $token): bool
    {
        $keys = FindTurnstileKeys::make()->handle();

        if ($keys === null) {
            return true;
        }

        if ($token === '' || strlen($token) > self::TOKEN_MAX) {
            return false;
        }

        try {
            $response = $this->ask($keys, $token);
        } catch (ConnectionException $exception) {
            report(TurnstileUnavailable::because($exception->getMessage(), $exception));

            return false;
        }

        $siteErrors = array_intersect($this->errorCodes($response), self::SITE_ERRORS);

        if ($response->failed() || $siteErrors !== []) {
            report(TurnstileUnavailable::because("Cloudflare answered {$response->status()} ".implode(', ', $siteErrors)));

            return false;
        }

        return $response->json('success') === true;
    }

    /**
     * @throws ConnectionException
     */
    private function ask(TurnstileKeys $keys, string $token): Response
    {
        return Http::asForm()->timeout(5)->post(self::VERIFY_URL, [
            'secret' => $keys->secretKey,
            'response' => $token,
        ]);
    }

    /**
     * @return list<string>
     */
    private function errorCodes(Response $response): array
    {
        $codes = $response->json('error-codes');

        return is_array($codes) ? array_values(array_filter($codes, is_string(...))) : [];
    }
}
