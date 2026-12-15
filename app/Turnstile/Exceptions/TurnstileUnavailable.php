<?php

declare(strict_types=1);

namespace App\Turnstile\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Cloudflare could not say whether a person filled in a form: it was not reached, or it turned down the request of the
 * site, for instance for a wrong secret key. Until that is fixed, no message gets through.
 */
final class TurnstileUnavailable extends RuntimeException
{
    public static function because(string $reason, ?Throwable $previous = null): self
    {
        return new self("Turnstile could not check a form: {$reason}", previous: $previous);
    }
}
