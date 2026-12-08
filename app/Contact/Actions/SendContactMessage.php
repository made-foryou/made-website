<?php

declare(strict_types=1);

namespace App\Contact\Actions;

use App\Contact\Data\ContactMessage;
use App\Contact\Data\ContactPerson;
use App\Contact\Exceptions\ContactMessageNotSent;
use App\Contact\Mail\ContactMessageReceived;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Lorisleiva\Actions\Concerns\AsAction;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

final class SendContactMessage
{
    use AsAction;

    /**
     * Mails the message to the person the visitor chose. Their address comes from the site, never from the form, and
     * their answer goes straight to the visitor.
     *
     * @return ContactPerson who got the message
     *
     * @throws ContactMessageNotSent when the mail service does not take it
     */
    public function handle(ContactMessage $message): ContactPerson
    {
        $recipient = $this->recipient($message->recipient);

        try {
            Mail::to(new Address($recipient->email, $recipient->name))->send(new ContactMessageReceived($message, $recipient));
        } catch (TransportExceptionInterface $exception) {
            throw ContactMessageNotSent::because($exception);
        }

        return $recipient;
    }

    private function recipient(string $key): ContactPerson
    {
        foreach (ListContactPeople::make()->handle() as $person) {
            if ($person->key === $key) {
                return $person;
            }
        }

        throw new InvalidArgumentException("Nobody to write to under the key {$key}.");
    }
}
