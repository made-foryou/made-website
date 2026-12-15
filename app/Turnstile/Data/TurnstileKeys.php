<?php

declare(strict_types=1);

namespace App\Turnstile\Data;

/**
 * The keys of the site in Cloudflare Turnstile: the site key goes into the widget, the secret key with every check.
 */
final readonly class TurnstileKeys
{
    public function __construct(
        public string $siteKey,
        public string $secretKey,
    ) {}
}
