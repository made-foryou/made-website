<?php

declare(strict_types=1);

namespace App\Turnstile\Actions;

use App\Turnstile\Data\TurnstileKeys;
use Lorisleiva\Actions\Concerns\AsAction;

final class FindTurnstileKeys
{
    use AsAction;

    /**
     * The keys from config/services.php, or null while one of them is missing: then Turnstile is off. Only both keys
     * work together, as a widget without a check stops nothing and a check without a widget stops every message.
     */
    public function handle(): ?TurnstileKeys
    {
        $siteKey = config('services.turnstile.site_key');
        $secretKey = config('services.turnstile.secret_key');

        if (! is_string($siteKey) || $siteKey === '' || ! is_string($secretKey) || $secretKey === '') {
            return null;
        }

        return new TurnstileKeys($siteKey, $secretKey);
    }
}
