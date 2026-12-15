<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Contact\Actions\ListContactPeople;
use App\Contact\Data\ContactMessage;
use App\Contact\Data\ContactPerson;
use App\Http\Responses\ContactFormResponse;
use App\Turnstile\Actions\VerifyTurnstileToken;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * The contact form of a contact strip. Besides what the visitor sees it holds the id of its strip, to come back to the
 * right form, "website": a field a visitor never sees, so only a bot fills it in, and the token of the Turnstile widget.
 */
final class SendContactMessageRequest extends FormRequest
{
    public const int NAME_MAX = 120;

    public const int EMAIL_MAX = 254;

    public const int MESSAGE_MAX = 5000;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $recipients = array_map(fn (ContactPerson $person): string => $person->key, ListContactPeople::make()->handle());

        return [
            'strip' => ['required', 'uuid'],
            'ontvanger' => ['required', 'string', Rule::in($recipients)],
            'naam' => ['required', 'string', 'max:'.self::NAME_MAX],
            'email' => ['required', 'string', 'email:strict', 'max:'.self::EMAIL_MAX],
            'bericht' => ['required', 'string', 'max:'.self::MESSAGE_MAX],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $recipient = (string) __('site.contact_form.errors.recipient');
        $name = (string) __('site.contact_form.errors.name');
        $email = (string) __('site.contact_form.errors.email_invalid');
        $message = (string) __('site.contact_form.errors.message');

        return [
            'ontvanger.required' => $recipient,
            'ontvanger.string' => $recipient,
            'ontvanger.in' => $recipient,
            'naam.required' => $name,
            'naam.string' => $name,
            'naam.max' => (string) __('site.contact_form.errors.name_max'),
            'email.required' => (string) __('site.contact_form.errors.email'),
            'email.string' => $email,
            'email.email' => $email,
            'email.max' => $email,
            'bericht.required' => $message,
            'bericht.string' => $message,
            'bericht.max' => (string) __('site.contact_form.errors.message_max'),
        ];
    }

    /**
     * A bot that fills in "website" gets the same answer as a visitor whose message could not be sent. Cloudflare checks
     * the token only when the rest of the form is right, as it takes every token once.
     *
     * @return list<Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->filled('website')) {
                    $validator->errors()->add(ContactFormResponse::PROBLEM, (string) __('site.contact_form.failed'));
                }
            },
            function (Validator $validator): void {
                if ($validator->errors()->isEmpty() && ! VerifyTurnstileToken::make()->handle($this->turnstileToken())) {
                    $validator->errors()->add(ContactFormResponse::PROBLEM, (string) __('site.contact_form.not_verified'));
                }
            },
        ];
    }

    public function contactMessage(): ContactMessage
    {
        return new ContactMessage(
            recipient: $this->string('ontvanger')->toString(),
            name: $this->string('naam')->toString(),
            email: $this->string('email')->toString(),
            message: $this->string('bericht')->toString(),
            page: url()->previous(),
            receivedAt: CarbonImmutable::now(),
        );
    }

    private function turnstileToken(): string
    {
        $token = $this->input(VerifyTurnstileToken::FIELD);

        return is_string($token) ? $token : '';
    }

    protected function getRedirectUrl(): string
    {
        return ContactFormResponse::formUrl($this);
    }
}
