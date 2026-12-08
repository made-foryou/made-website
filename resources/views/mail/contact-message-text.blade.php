{!! __('site.contact_mail.heading', ['name' => $contactMessage->name]) !!}

{!! __('site.contact_mail.from') !!}: {!! $contactMessage->name !!}
{!! __('site.contact_mail.email') !!}: {!! $contactMessage->email !!}
{!! __('site.contact_mail.to') !!}: {!! $recipient->name !!}
{!! __('site.contact_mail.received') !!}: {!! $receivedAt !!}
@if ($contactMessage->page)
{!! __('site.contact_mail.page') !!}: {!! $contactMessage->page !!}
@endif

{!! __('site.contact_mail.message') !!}:
{!! $contactMessage->message !!}

--
{!! __('site.contact_mail.footer', ['site' => $site, 'name' => $contactMessage->name]) !!}
