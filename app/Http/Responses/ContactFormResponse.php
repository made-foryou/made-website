<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Contact\Data\ContactPerson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Every answer to the contact form goes back to the form on the page it came from, at its own strip: sent, or with
 * what stopped it and what the visitor typed.
 */
final class ContactFormResponse
{
    /** The error that is about the whole form, not about a field. */
    public const string PROBLEM = 'formulier';

    /** The flash that says which form sent a message, to whom and for which address. */
    public const string SENT = 'contact_sent';

    public static function sent(Request $request, ContactPerson $recipient): RedirectResponse
    {
        return redirect()->to(self::formUrl($request))->with(self::SENT, [
            'strip' => $request->string('strip')->toString(),
            'recipient' => $recipient->key,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public static function problem(Request $request, string $problem): RedirectResponse
    {
        return redirect()->to(self::formUrl($request))
            ->withInput($request->except('_token', 'website'))
            ->withErrors([self::PROBLEM => $problem]);
    }

    /**
     * The page the form was on, at the form; the strip is only part of the address when it is a strip id.
     */
    public static function formUrl(Request $request): string
    {
        $strip = $request->string('strip')->toString();

        return url()->previous().(Str::isUuid($strip) ? "#contact-{$strip}" : '');
    }
}
