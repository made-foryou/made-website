<?php

declare(strict_types=1);

namespace App\Contact\Data;

use Carbon\CarbonImmutable;

/**
 * What a visitor wrote in the contact form.
 */
final readonly class ContactMessage
{
    /**
     * @param  string  $recipient  the key of the person it goes to (ContactPerson::$key)
     * @param  string|null  $page  the address of the page the visitor wrote from
     */
    public function __construct(
        public string $recipient,
        public string $name,
        public string $email,
        public string $message,
        public ?string $page,
        public CarbonImmutable $receivedAt,
    ) {}
}
