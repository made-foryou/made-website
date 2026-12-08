{{--
    Who to reach and the contact form (App\Cms\Strips\Contact). The people
    come from config/site.php; the editor chooses who the form goes to first.
    Sending the form comes in a later step.
--}}
<x-site.strip :strip="$strip" class="contact">
    <div class="g contact-g">
        <div class="contact-tekst">
            <x-site.strip-label :text="$strip->label" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" @class(['display' => ($strip->kop['tag'] ?? null) === 'h1', 'k2' => ($strip->kop['tag'] ?? null) !== 'h1']) emphasis />
            <x-site.rich-text :html="$strip->tekst" field="tekst" />

            <div class="contactrijen">
                @foreach ($strip->mensen as $person)
                    <div class="contactrij">
                        <p class="lbl">
                            @foreach ($person->codes as $code)@if (! $loop->first)<span class="s">/</span>@endif{{ $code }}@endforeach
                            @if ($person->group)
                                <span class="s">/</span> {{ $person->group }}
                            @endif
                        </p>
                        <div>
                            <p class="contactrij-naam">
                                @if ($person->url)
                                    <a href="{{ $person->url }}">{{ $person->name }}</a>
                                @else
                                    {{ $person->name }}
                                @endif
                            </p>
                            <p class="bij">{{ $person->role }}</p>
                        </div>
                        <a class="contactrij-mail" href="mailto:{{ $person->email }}">{{ $person->email }}</a>
                    </div>
                @endforeach
            </div>
        </div>

        <form class="contactform op-licht" method="post">
            @csrf

            <fieldset class="keuzes">
                <legend>{{ __('site.contact_form.recipient') }}</legend>
                <div class="keuzes-rij">
                    @foreach ($strip->mensen as $person)
                        <label class="keuze">
                            <input type="radio" name="ontvanger" value="{{ $person->key }}" @checked($person->key === $strip->ontvanger)>
                            <span><b>{{ $person->name }}</b><small>{{ $person->role }}</small></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="velden-rij">
                <div class="veld">
                    <label for="contact-naam-{{ $strip->id }}">{{ __('site.contact_form.name') }}</label>
                    <input id="contact-naam-{{ $strip->id }}" name="naam" type="text" autocomplete="name" placeholder="{{ __('site.contact_form.name_placeholder') }}" required>
                </div>
                <div class="veld">
                    <label for="contact-mail-{{ $strip->id }}">{{ __('site.contact_form.email') }}</label>
                    <input id="contact-mail-{{ $strip->id }}" name="email" type="email" autocomplete="email" placeholder="{{ __('site.contact_form.email_placeholder') }}" required>
                </div>
            </div>

            <div class="veld">
                <label for="contact-bericht-{{ $strip->id }}">{{ __('site.contact_form.message') }}</label>
                <textarea id="contact-bericht-{{ $strip->id }}" name="bericht" rows="5" required></textarea>
            </div>

            <div class="contactform-voet">
                <p class="bij">{{ __('site.contact_form.privacy') }}</p>
                <button class="kn kn--primair" type="submit">{{ __('site.contact_form.send') }}</button>
            </div>
        </form>
    </div>
</x-site.strip>
