<?php

declare(strict_types=1);

namespace App\Contact\Actions;

use App\Contact\Data\ContactPerson;
use Illuminate\Support\Facades\Config;
use Lorisleiva\Actions\Concerns\AsAction;

final class ListContactPeople
{
    use AsAction;

    public const string GENERAL = 'algemeen';

    /**
     * The general address first, then the person behind every group of services that has one (config/site.php).
     *
     * @return list<ContactPerson>
     */
    public function handle(): array
    {
        /** @var array<string, array{codes: list<string>, person?: string, email?: string, page?: string}> $groups */
        $groups = Config::array('site.services');
        $people = [new ContactPerson(
            key: self::GENERAL,
            codes: ['MA', 'DE'],
            group: null,
            name: (string) __('site.contact_people.general'),
            role: (string) __('site.contact_people.roles.'.self::GENERAL),
            email: Config::string('site.email'),
            url: null,
        )];

        foreach ($groups as $key => $group) {
            if (! isset($group['person'], $group['email'])) {
                continue;
            }

            $people[] = new ContactPerson(
                key: $key,
                codes: $group['codes'],
                group: (string) __("site.menus.{$key}"),
                name: $group['person'],
                role: (string) __("site.contact_people.roles.{$key}"),
                email: $group['email'],
                url: isset($group['page']) ? url($group['page']) : null,
            );
        }

        return $people;
    }
}
