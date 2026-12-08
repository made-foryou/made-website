{{--
    Who to reach and the contact form (App\Cms\Strips\Contact). The people
    come from config/site.php; the editor chooses who the form goes to first.
    The form itself, and what it says once it was sent, is <x-site.contact-form>.
--}}
<x-site.strip :strip="$strip" class="contact">
    {{-- On a wide screen the parts come in one after the other as the strip scrolls in (data-fase, components/beweging.css). --}}
    <div class="g contact-g" data-tijdlijn>
        <div class="contact-tekst">
            <x-site.strip-label :text="$strip->label" class="an-op" data-fase="0.04,0.4" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" @class(['display' => ($strip->kop['tag'] ?? null) === 'h1', 'k2' => ($strip->kop['tag'] ?? null) !== 'h1', 'an-op']) data-fase="0.1,0.45" emphasis />
            <x-site.rich-text :html="$strip->tekst" field="tekst" class="an-op" data-fase="0.18,0.45" />

            <div class="contactrijen">
                @foreach ($strip->mensen as $person)
                    <div class="contactrij an-op" data-fase="{{ round(0.3 + 0.08 * $loop->index, 2) }},0.45">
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

        <x-site.contact-form :strip="$strip->id" :people="$strip->mensen" :recipient="$strip->ontvanger" class="an-op" data-fase="0.12,0.5" />
    </div>
</x-site.strip>
