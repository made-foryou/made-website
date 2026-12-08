<?php

declare(strict_types=1);

namespace App\Contact\Data;

/**
 * Someone at MADE to write to: the general address or the person behind a group of services.
 */
final readonly class ContactPerson
{
    /**
     * @param  string  $key  the value of the recipient in the contact form: "algemeen" or the key of a group
     * @param  list<string>  $codes  the letters of the group, such as MA, or MA and DE for the general address
     * @param  string|null  $group  the name of the group of services; null for the general address
     * @param  string  $name  "Algemeen" or the name of the person
     * @param  string  $role  what they do, or who should write to the general address
     * @param  string|null  $url  the page about the person; null for the general address
     */
    public function __construct(
        public string $key,
        public array $codes,
        public ?string $group,
        public string $name,
        public string $role,
        public string $email,
        public ?string $url,
    ) {}
}
