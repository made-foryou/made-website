{{--
    The message of a visitor for the person at MADE they chose
    (App\Contact\Mail\ContactMessageReceived). Plain tables and inline styles,
    because mail clients ignore the stylesheets of the site. Everything the
    visitor typed is escaped.
--}}
@php($name = $contactMessage->name)
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('site.contact_mail.subject', ['name' => $name]) }}</title>
</head>
<body style="margin:0;padding:0;background:#f3f1e8;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f1e8;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fbfaf5;border:1px solid #dedbcd;border-radius:24px;">
                    <tr>
                        <td style="padding:36px 40px 8px;font-family:Arial,Helvetica,sans-serif;color:#0e2b26;">
                            <p style="margin:0 0 10px;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#8a6210;">
                                {{ __('site.contact_mail.label') }}
                            </p>
                            <h1 style="margin:0;font-size:24px;line-height:1.25;color:#0e2b26;">
                                {{ __('site.contact_mail.heading', ['name' => $name]) }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 40px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.5;color:#0e2b26;">
                                <tr>
                                    <td width="110" valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;color:#47564f;">{{ __('site.contact_mail.from') }}</td>
                                    <td valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;">{{ $name }}</td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;color:#47564f;">{{ __('site.contact_mail.email') }}</td>
                                    <td valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;"><a href="mailto:{{ $contactMessage->email }}" style="color:#8a6210;">{{ $contactMessage->email }}</a></td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;color:#47564f;">{{ __('site.contact_mail.to') }}</td>
                                    <td valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;">{{ $recipient->name }}</td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;color:#47564f;">{{ __('site.contact_mail.received') }}</td>
                                    <td valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;">{{ $receivedAt }}</td>
                                </tr>
                                @if ($contactMessage->page)
                                    <tr>
                                        <td width="110" valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;border-bottom:1px solid #dedbcd;color:#47564f;">{{ __('site.contact_mail.page') }}</td>
                                        <td valign="top" style="padding:8px 0;border-top:1px solid #dedbcd;border-bottom:1px solid #dedbcd;word-break:break-all;">{{ $contactMessage->page }}</td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 40px 0;font-family:Arial,Helvetica,sans-serif;">
                            <p style="margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#47564f;">
                                {{ __('site.contact_mail.message') }}
                            </p>
                            <div style="padding:18px 20px;background:#f3f1e8;border-radius:10px;font-size:16px;line-height:1.6;color:#0e2b26;">
                                {!! nl2br(e($contactMessage->message)) !!}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 40px 40px;font-family:Arial,Helvetica,sans-serif;">
                            <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode(__('site.contact_mail.subject', ['name' => $name])) }}" style="display:inline-block;padding:12px 22px;background:#0e2b26;border-radius:999px;color:#fbfaf5;font-size:15px;font-weight:700;text-decoration:none;">
                                {{ __('site.contact_mail.answer', ['name' => $name]) }}
                            </a>
                        </td>
                    </tr>
                </table>
                <p style="max-width:520px;margin:20px auto 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.5;color:#47564f;">
                    {{ __('site.contact_mail.footer', ['site' => $site, 'name' => $name]) }}
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
