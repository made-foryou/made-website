<?php

declare(strict_types=1);

namespace App\Contact\Mail;

use App\Contact\Data\ContactMessage;
use App\Contact\Data\ContactPerson;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

/**
 * The message of a visitor, for the person at MADE they chose. Answering it goes straight to the visitor.
 */
final class ContactMessageReceived extends Mailable
{
    /**
     * Not called $message: every mail view gets the mail itself as $message.
     */
    public function __construct(
        public readonly ContactMessage $contactMessage,
        public readonly ContactPerson $recipient,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contactMessage->email, $this->contactMessage->name)],
            subject: (string) __('site.contact_mail.subject', ['name' => $this->contactMessage->name]),
            tags: ['contactformulier'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-message',
            text: 'mail.contact-message-text',
            with: [
                'receivedAt' => $this->contactMessage->receivedAt
                    ->setTimezone(Config::string('app.timezone'))
                    ->settings(['locale' => App::getLocale()])
                    ->translatedFormat((string) __('site.contact_mail.received_format')),
                'site' => (string) parse_url(Config::string('app.url'), PHP_URL_HOST),
            ],
        );
    }
}
