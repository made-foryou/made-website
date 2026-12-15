{{--
    The contact form of a contact strip (App\View\Components\Site\ContactForm),
    or, once it was sent, who has the message. It posts to contact.send, which
    comes back here at #contact-{strip}. The field "website" is hidden from
    visitors and screen readers: only a bot fills it in.
--}}
@if ($sentHeading)
    <div id="contact-{{ $strip }}" {{ $attributes->class(['contactform', 'contactform--verstuurd', 'op-licht']) }} role="status">
        <span class="contactform-vink" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="26" height="26"><path d="M5 12.5 10 17.5 19 7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" /></svg>
        </span>
        <p class="lbl">{{ __('site.contact_form.sent.label') }}</p>
        <h3 class="k3">{{ $sentHeading }}</h3>
        <p class="klein">{{ $sentText }}</p>
    </div>
@else
    <form id="contact-{{ $strip }}" {{ $attributes->class(['contactform', 'op-licht']) }} method="post" action="{{ route('contact.send') }}">
        @csrf
        <input type="hidden" name="strip" value="{{ $strip }}">

        <div class="contactform-bot" aria-hidden="true">
            <label for="contact-website-{{ $strip }}">{{ __('site.contact_form.bot_field') }}</label>
            <input id="contact-website-{{ $strip }}" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>

        @if ($problem())
            <p class="contactform-melding" role="alert">
                {{ $problem() }} {{ __('site.contact_form.mail_directly') }} <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>.
            </p>
        @elseif ($missingCount() > 0)
            <p class="contactform-melding" role="alert">
                <strong>{{ __('site.contact_form.almost') }}</strong> {{ trans_choice('site.contact_form.missing', $missingCount()) }}
            </p>
        @endif

        <fieldset class="keuzes an-op" data-fase="0.34,0.45" @if ($fieldError('ontvanger')) aria-describedby="contact-ontvanger-{{ $strip }}-fout" @endif>
            <legend>{{ __('site.contact_form.recipient') }}</legend>
            <div class="keuzes-rij">
                @foreach ($people as $person)
                    <label class="keuze">
                        <input type="radio" name="ontvanger" value="{{ $person->key }}" @checked($person->key === $chosen())>
                        <span><b>{{ $person->name }}</b><small>{{ $person->role }}</small></span>
                    </label>
                @endforeach
            </div>
            @if ($fieldError('ontvanger'))
                <p class="veld-fout" id="contact-ontvanger-{{ $strip }}-fout">{{ $fieldError('ontvanger') }}</p>
            @endif
        </fieldset>

        <div class="velden-rij an-op" data-fase="0.46,0.45">
            <div @class(['veld', 'veld--fout' => $fieldError('naam')])>
                <label for="contact-naam-{{ $strip }}">{{ __('site.contact_form.name') }}</label>
                <input id="contact-naam-{{ $strip }}" name="naam" type="text" autocomplete="name" placeholder="{{ __('site.contact_form.name_placeholder') }}" maxlength="{{ $nameMax }}" value="{{ $typed('naam') }}" required @if ($fieldError('naam')) aria-invalid="true" aria-describedby="contact-naam-{{ $strip }}-fout" @endif>
                @if ($fieldError('naam'))
                    <p class="veld-fout" id="contact-naam-{{ $strip }}-fout">{{ $fieldError('naam') }}</p>
                @endif
            </div>
            <div @class(['veld', 'veld--fout' => $fieldError('email')])>
                <label for="contact-mail-{{ $strip }}">{{ __('site.contact_form.email') }}</label>
                <input id="contact-mail-{{ $strip }}" name="email" type="email" autocomplete="email" placeholder="{{ __('site.contact_form.email_placeholder') }}" maxlength="{{ $emailMax }}" value="{{ $typed('email') }}" required @if ($fieldError('email')) aria-invalid="true" aria-describedby="contact-mail-{{ $strip }}-fout" @endif>
                @if ($fieldError('email'))
                    <p class="veld-fout" id="contact-mail-{{ $strip }}-fout">{{ $fieldError('email') }}</p>
                @endif
            </div>
        </div>

        <div @class(['veld', 'veld--fout' => $fieldError('bericht'), 'an-op']) data-fase="0.56,0.45">
            <label for="contact-bericht-{{ $strip }}">{{ __('site.contact_form.message') }}</label>
            <textarea id="contact-bericht-{{ $strip }}" name="bericht" rows="5" maxlength="{{ $messageMax }}" required @if ($fieldError('bericht')) aria-invalid="true" aria-describedby="contact-bericht-{{ $strip }}-fout" @endif>{{ $typed('bericht') }}</textarea>
            @if ($fieldError('bericht'))
                <p class="veld-fout" id="contact-bericht-{{ $strip }}-fout">{{ $fieldError('bericht') }}</p>
            @endif
        </div>

        @if ($turnstileSiteKey)
            <x-site.turnstile class="contactform-turnstile" :site-key="$turnstileSiteKey" />
        @endif

        <div class="contactform-voet an-op" data-fase="0.66,0.45">
            <p class="bij">{{ __('site.contact_form.privacy') }}</p>
            <button class="kn kn--primair" type="submit">{{ __('site.contact_form.send') }}</button>
        </div>
    </form>
@endif
