<?php

declare(strict_types=1);

namespace App\View\Components\Site;

use App\Contact\Actions\ListContactPeople;
use App\Contact\Data\ContactPerson;
use App\Http\Requests\SendContactMessageRequest;
use App\Http\Responses\ContactFormResponse;
use App\Turnstile\Actions\FindTurnstileKeys;
use Illuminate\Contracts\View\View;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;

/**
 * The contact form of one contact strip. After it was sent it says who has the message; when it was refused it shows
 * what stopped it, with what the visitor typed. Both only in the form that was sent, not in another one on the page.
 */
final class ContactForm extends Component
{
    /** The fields that can be wrong, in the order they stand in the form. */
    private const array FIELDS = ['ontvanger', 'naam', 'email', 'bericht'];

    public readonly ?string $sentHeading;

    public readonly ?string $sentText;

    public readonly bool $isAnswer;

    public readonly int $nameMax;

    public readonly int $emailMax;

    public readonly int $messageMax;

    /** The key for the Turnstile widget, or null while Turnstile is off. */
    public readonly ?string $turnstileSiteKey;

    /**
     * @param  string  $strip  the id of the contact strip
     * @param  list<ContactPerson>  $people  who the visitor can write to
     * @param  string  $recipient  the key of the person the editor chose first
     */
    public function __construct(
        public string $strip,
        public array $people,
        public string $recipient,
    ) {
        $this->isAnswer = old('strip') === $strip;
        [$this->sentHeading, $this->sentText] = $this->sent();
        $this->nameMax = SendContactMessageRequest::NAME_MAX;
        $this->emailMax = SendContactMessageRequest::EMAIL_MAX;
        $this->messageMax = SendContactMessageRequest::MESSAGE_MAX;
        $this->turnstileSiteKey = FindTurnstileKeys::make()->handle()?->siteKey;
    }

    public function render(): View
    {
        return view('components.site.contact-form');
    }

    /**
     * What the visitor typed in this form, after it was refused.
     */
    public function typed(string $field): string
    {
        $value = $this->isAnswer ? old($field) : null;

        return is_string($value) ? $value : '';
    }

    public function chosen(): string
    {
        return $this->typed('ontvanger') ?: $this->recipient;
    }

    public function fieldError(string $field): ?string
    {
        return $this->errors()->first($field) ?: null;
    }

    /**
     * What stopped the whole form (sending failed, too many messages), or null.
     */
    public function problem(): ?string
    {
        return $this->fieldError(ContactFormResponse::PROBLEM);
    }

    public function missingCount(): int
    {
        return count(array_filter(self::FIELDS, fn (string $field): bool => $this->fieldError($field) !== null));
    }

    private function errors(): ViewErrorBag
    {
        $errors = session('errors');

        return $this->isAnswer && $errors instanceof ViewErrorBag ? $errors : new ViewErrorBag;
    }

    /**
     * The heading and text that say this form was sent, or nulls.
     *
     * @return array{0: ?string, 1: ?string}
     */
    private function sent(): array
    {
        $sent = session(ContactFormResponse::SENT);

        if (! is_array($sent) || ($sent['strip'] ?? null) !== $this->strip) {
            return [null, null];
        }

        $email = is_string($sent['email'] ?? null) ? $sent['email'] : '';
        $person = array_find($this->people, fn (ContactPerson $person): bool => $person->key === ($sent['recipient'] ?? null));
        $heading = $person === null || $person->key === ListContactPeople::GENERAL
            ? __('site.contact_form.sent.heading_general')
            : __('site.contact_form.sent.heading', ['name' => $person->name]);

        return [(string) $heading, (string) __('site.contact_form.sent.text', ['email' => $email])];
    }
}
