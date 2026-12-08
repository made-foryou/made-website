{{--
    The hero (App\Cms\Strips\Hero). Home has its own picture: one photo between
    two slanted shapes, with a card on it. The other pages show one, two or
    three photos beside the text, on the right or, mirrored, on the left.
--}}
@php
    $photos = array_values(array_filter(array_column($strip->fotos, 'foto')));
    $isHome = $strip->opzet === \App\Cms\Strips\Hero::HOME;
    $tile = in_array($strip->codes, ['MA', 'DE'], true) ? $strip->codes : null;
@endphp

<x-site.strip :strip="$strip" @class(['hero', 'hero--home' => $isHome])>
    @if ($isHome)
        <x-slot:behind>
            <span class="sfeer an-pil-op" aria-hidden="true"></span>
        </x-slot:behind>
    @endif

    <div @class(['g', 'hero-g', 'is-gespiegeld' => ! $isHome && $strip->fotokant === 'links', 'hero-g--zonder-foto' => $photos === []])>
        <div class="hero-tekst">
            <x-site.breadcrumb :breadcrumb="$strip->kruimel" class="an-op" />
            <x-site.strip-label :codes="$strip->codes" :text="$strip->label" class="an-op" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" class="display hero-kop an-kop" emphasis />

            @if (filled($strip->intro))
                <p class="intro an-op" data-cms-field="intro">{!! nl2br(e($strip->intro)) !!}</p>
            @endif

            @if (filled($strip->tekst))
                <p class="tekst an-op" data-cms-field="tekst">{!! nl2br(e($strip->tekst)) !!}</p>
            @endif

            <x-site.actions :actions="$strip->acties" class="hero-acties an-op" />
        </div>

        @if ($isHome && $photos !== [])
            <div class="hero-beeld">
                <span class="hs hs--groen an-pil-op" aria-hidden="true"></span>
                <span class="hs hs--amber an-pil-neer" aria-hidden="true"></span>
                <x-site.photo :image="$photos[0]" field="foto" class="hero-foto an-foto" :ratio="4 / 5" sizes="(max-width: 760px) 100vw, 460px" eager />

                @if (filled($strip->bijschrift))
                    <div class="hero-kaart an-pop">
                        <x-site.brand-mark />
                        <p class="lbl" data-cms-field="bijschrift"><x-site.slashed :text="$strip->bijschrift" /></p>
                    </div>
                @endif
            </div>
        @elseif ($photos !== [])
            <div class="hero-media">
                @if (count($photos) === 1)
                    <div class="enkel">
                        <div data-cms-items="fotos">
                            <x-site.photo :image="$photos[0]" field="foto" class="hero-foto an-fade" :ratio="4 / 5" sizes="(max-width: 760px) 100vw, 440px" eager />
                        </div>
                        <span class="enkel-tegel an-pop" aria-hidden="true"><x-site.brand-mark :size="64" /></span>
                    </div>
                @elseif (count($photos) === 2)
                    <div class="duo-beeld" data-cms-items="fotos">
                        <x-site.photo :image="$photos[0]" field="foto" class="duo-hoofd an-fade" :ratio="4 / 5" sizes="(max-width: 760px) 100vw, 360px" eager />
                        <div class="collage-klein duo-klein an-fade">
                            <x-site.photo :image="$photos[1]" field="foto" class="collage-foto" :ratio="1" sizes="(max-width: 760px) 1px, 200px" />
                            @if ($tile)
                                <span class="tegel klein-tegel an-pop" aria-hidden="true">{{ $tile }}</span>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="collage" data-cms-items="fotos">
                        <x-site.photo :image="$photos[0]" field="foto" class="collage-hoofd an-fade" :ratio="4 / 5" sizes="(max-width: 760px) 100vw, 350px" eager />
                        <div class="collage-klein ck-1 an-fade">
                            <x-site.photo :image="$photos[1]" field="foto" class="collage-foto" :ratio="1" sizes="(max-width: 760px) 1px, 200px" />
                            <span class="tegel klein-tegel klein-tegel--onder an-pop" aria-hidden="true">MA</span>
                        </div>
                        <div class="collage-klein ck-2 an-fade">
                            <x-site.photo :image="$photos[2]" field="foto" class="collage-foto" :ratio="1" sizes="(max-width: 760px) 1px, 200px" />
                            <span class="tegel klein-tegel an-pop" aria-hidden="true">DE</span>
                        </div>
                    </div>
                @endif

                @if (filled($strip->bijschrift))
                    <p @class(['lbl', 'hero-bijschrift', 'hero-bijschrift--naast' => count($photos) === 1, 'an-op']) data-cms-field="bijschrift"><x-site.slashed :text="$strip->bijschrift" /></p>
                @endif
            </div>
        @endif
    </div>
</x-site.strip>
