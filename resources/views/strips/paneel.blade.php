{{--
    A wide photo with a panel half over it (App\Cms\Strips\Paneel). The panel
    is dark or white; on a dark strip a dark panel turns a shade lighter.
--}}
@php
    $tiles = is_string($strip->codes) && $strip->codes !== \App\Cms\Fields\StripFields::NO_CODES ? explode('/', $strip->codes) : [];
    $isDark = $strip->paneel === 'donker';
    $photoRight = $strip->fotokant === 'rechts';
@endphp

<x-site.strip :strip="$strip" class="pn">
    <div @class(['g', 'pn-g', 'is-foto-rechts' => $photoRight, 'pn-g--zonder-foto' => ! $strip->foto])>
        @if ($strip->foto)
            <div class="pn-foto">
                <x-site.photo :image="$strip->foto" field="foto" :class="$photoRight ? 'an-fade' : 'an-foto'" :ratio="16 / 10" sizes="(max-width: 760px) 100vw, 740px" />
            </div>
        @endif

        {{-- The panel sweeps in from its open side, away from the photo. --}}
        <div @class(['paneel', 'paneel--donker op-donker' => $isDark, 'op-licht' => ! $isDark, 'an-veeg' => ! $photoRight, 'an-veeg-l' => $photoRight])>
            @if ($tiles !== [])
                <div class="paneel-tegels" aria-hidden="true">
                    @foreach ($tiles as $tile)
                        @if (! $loop->first)
                            <span class="vslash an-slash"></span>
                        @endif
                        <span @class(['tegel', 'an-pop' => $loop->count === 1, 'an-links' => $loop->count > 1 && $loop->first, 'an-rechts' => $loop->count > 1 && $loop->last])>{{ $tile }}</span>
                    @endforeach
                </div>
            @endif

            <x-site.strip-label :text="$strip->label" class="an-op" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" class="k1 an-op" emphasis />

            @if (filled($strip->tekst))
                <p class="tekst an-op" data-cms-field="tekst">{!! nl2br(e($strip->tekst)) !!}</p>
            @endif

            @if ($strip->knop)
                <p class="paneel-actie an-op">
                    <x-made-cms::link :link="$strip->knop['link']" field="knop" class="kn kn--primair">{{ $strip->knop['text'] }}</x-made-cms::link>
                </p>
            @endif
        </div>
    </div>
</x-site.strip>
