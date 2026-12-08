{{--
    A card per person (App\Cms\Strips\Personen): the photo with the tile of
    their group, their roles and a short text. The whole card is the link to
    their page.
--}}
<x-site.strip :strip="$strip" class="personen">
    @if (filled($strip->label) || filled($strip->kop))
        <div class="personen-kop an-rust">
            <x-site.strip-label :text="$strip->label" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" class="k1" emphasis />
        </div>
    @endif

    <div class="g personen-g" data-cms-items="personen">
        @foreach ($strip->personen as $person)
            <div class="personen-plek an-op">
                <x-made-cms::link :link="$person['link']" field="link" class="persoonkaart">
                    <span class="persoonkaart-foto">
                        @if ($person['foto'])
                            <img
                                src="{{ $person['foto']['url'] }}"
                                @if ($person['foto']['srcset']) srcset="{{ $person['foto']['srcset'] }}" sizes="(max-width: 760px) 100vw, 230px" @endif
                                alt="{{ $person['foto']['alt'] }}"
                                loading="lazy"
                                decoding="async"
                                style="object-position: {{ round($person['foto']['focal']['x'] * 100, 2) }}% {{ round($person['foto']['focal']['y'] * 100, 2) }}%"
                                data-cms-field="foto"
                            >
                        @endif
                        <span class="tegel" aria-hidden="true">{{ implode('/', config("site.services.{$person['groep']}.codes", [])) }}</span>
                    </span>
                    <span class="persoonkaart-tekst">
                        <span class="lbl">{{ __("site.menus.{$person['groep']}") }}</span>
                        <x-made-cms::heading :heading="$person['naam']" field="naam" class="k2" />
                        @if (filled($person['rollen']))
                            <span class="bij" data-cms-field="rollen"><x-site.slashed :text="$person['rollen']" /></span>
                        @endif
                        @if (filled($person['tekst']))
                            <span class="klein" data-cms-field="tekst">{!! nl2br(e($person['tekst'])) !!}</span>
                        @endif
                        <span class="persoonkaart-meer">
                            <span class="kn-link">
                                {{ __('site.read_more_about', ['name' => \Illuminate\Support\Str::before($person['naam']['text'] ?? '', ' ')]) }}
                                <svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false"><path d="M3 8 H13 M9 4 L13 8 L9 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </span>
                        </span>
                    </span>
                </x-made-cms::link>
            </div>
        @endforeach
    </div>
</x-site.strip>
