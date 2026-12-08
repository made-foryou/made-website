<?php

declare(strict_types=1);

namespace App\Contact\Exceptions;

use RuntimeException;
use Throwable;

/**
 * The mail service did not take the message of a visitor, so nobody at MADE got it.
 */
final class ContactMessageNotSent extends RuntimeException
{
    public static function because(Throwable $reason): self
    {
        return new self("The contact message was not sent: {$reason->getMessage()}", previous: $reason);
    }
}
