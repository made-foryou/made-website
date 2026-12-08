{{--
    A way of working in numbered steps (App\Cms\Strips\Stappen), in rows of
    three. On Home the steps are cards on a timeline with a dot for each.
--}}
@php
    $isHome = $strip->opzet === \App\Cms\Strips\Stappen::HOME;
    $motion = $isHome ? 'an-op' : 'an-rust';
    /* On Home the dots, cards and numbers follow each other along the timeline: the phase of each step starts 0.4 later. */
    $phase = fn (int $step, float $after = 0.0): string => (string) round(0.05 + 0.4 * $step + $after, 2);
@endphp

<x-site.strip :strip="$strip" @class(['ss', 'ss--home' => $isHome])>
    <div class="ss-kop">
        <x-site.strip-label :codes="$strip->codes" :text="$strip->label" :class="$motion" />
        <x-made-cms::heading :heading="$strip->kop" field="kop" :class="'k1 '.$motion" emphasis />

        @if (filled($strip->tekst))
            <p class="tekst {{ $motion }}" data-cms-field="tekst">{!! nl2br(e($strip->tekst)) !!}</p>
        @endif
    </div>

    @if ($isHome)
        <div data-tijdlijn>
            <div class="tijdlijn" aria-hidden="true">
                <span class="tijdlijn-vul an-lijn" data-fase="0.05,{{ round(0.4 * count($strip->stappen), 2) }}"></span>
                @foreach ($strip->stappen as $step)
                    <span class="tijdlijn-plek"><span class="punt an-punt" data-fase="{{ $phase($loop->index) }},0.25"></span></span>
                @endforeach
            </div>

            <ol class="aanpak" data-cms-items="stappen">
                @foreach ($strip->stappen as $step)
                    <li class="aanpak-kaart an-op" data-fase="{{ $phase($loop->index) }},0.45">
                        <span class="cijfer an-cijfer" data-fase="{{ $phase($loop->index, 0.15) }},0.4" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <x-made-cms::heading :heading="$step['titel']" field="titel" class="k3" />
                        <p class="klein" data-cms-field="tekst">{!! nl2br(e($step['tekst'])) !!}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    @else
        <ol class="stappen" data-cms-items="stappen">
            @foreach ($strip->stappen as $step)
                <li class="stap an-rust">
                    <span class="nr" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }} <i>/</i></span>
                    <x-made-cms::heading :heading="$step['titel']" field="titel" class="k3" />
                    <p class="klein" data-cms-field="tekst">{!! nl2br(e($step['tekst'])) !!}</p>
                </li>
            @endforeach
        </ol>
    @endif
</x-site.strip>
