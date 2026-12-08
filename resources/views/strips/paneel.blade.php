{{--
    A wide photo with a panel half over it (App\Cms\Strips\Paneel). The panel
    is dark or white; on a dark strip a dark panel turns a shade lighter.
--}}
@php
    $tiles = is_string($strip->codes) && $strip->codes !== \App\Cms\Fields\StripFields::NO_CODES ? explode('/', $strip->codes) : [];
    $isDark = $strip->paneel === 'donker';
@endphp

<x-site.strip :strip="$strip" class="pn">
    <div @class(['g', 'pn-g', 'is-foto-rechts' => $strip->fotokant === 'rechts', 'pn-g--zonder-foto' => ! $strip->foto])>
        @if ($strip->foto)
            <div class="pn-foto">
                <x-site.photo :image="$strip->foto" field="foto" sizes="(max-width: 760px) 100vw, 740px" />
            </div>
        @endif

        <div @class(['paneel', 'paneel--donker op-donker' => $isDark, 'op-licht' => ! $isDark])>
            @if ($tiles !== [])
                <div class="paneel-tegels" aria-hidden="true">
                    @foreach ($tiles as $tile)
                        @if (! $loop->first)
                            <span class="vslash"></span>
                        @endif
                        <span class="tegel">{{ $tile }}</span>
                    @endforeach
                </div>
            @endif

            <x-site.strip-label :text="$strip->label" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" class="k1" emphasis />

            @if (filled($strip->tekst))
                <p class="tekst" data-cms-field="tekst">{!! nl2br(e($strip->tekst)) !!}</p>
            @endif

            @if ($strip->knop)
                <p class="paneel-actie">
                    <x-made-cms::link :link="$strip->knop['link']" field="knop" class="kn kn--primair">{{ $strip->knop['text'] }}</x-made-cms::link>
                </p>
            @endif
        </div>
    </div>
</x-site.strip>
