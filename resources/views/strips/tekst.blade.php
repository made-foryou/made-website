{{--
    Running text (App\Cms\Strips\Tekst): one column, text beside a photo, or
    two texts side by side under a heading over the full width.
--}}
@php
    $layout = $strip->opzet;
    $isLarge = $strip->kopgrootte === 'groot';
@endphp

<x-site.strip :strip="$strip" class="ts">
    @if ($layout === \App\Cms\Strips\Tekst::WITH_PHOTO)
        <div @class(['g', 'ts-g', "ts-g--{$strip->fotovorm}", 'is-foto-rechts' => $strip->fotokant === 'rechts', 'ts-g--zonder-foto' => ! $strip->foto])>
            @if ($strip->foto)
                <div class="ts-foto">
                    <x-site.photo :image="$strip->foto" field="foto" class="an-fade" :ratio="$strip->fotovorm === 'staand' ? 4 / 5 : 4 / 3" sizes="(max-width: 760px) 100vw, 550px" />

                    @if (filled($strip->bijschrift))
                        <div class="ts-bijschrift an-rust">
                            <span class="vslash" aria-hidden="true"></span>
                            <span class="vslash" aria-hidden="true"></span>
                            <p class="lbl" data-cms-field="bijschrift"><x-site.slashed :text="$strip->bijschrift" /></p>
                        </div>
                    @endif
                </div>
            @endif

            <div class="ts-tekst">
                <div class="ts-kop">
                    <x-site.strip-label :codes="$strip->codes" :text="$strip->label" class="an-rust" pill-class="an-tegel" />
                    <x-made-cms::heading :heading="$strip->kop" field="kop" class="k2 an-kop" emphasis />
                </div>
                <x-site.rich-text :html="$strip->tekst" field="tekst" class="an-tekst" />
                @include('strips.partials.text-button')
            </div>
        </div>
    @elseif ($layout === \App\Cms\Strips\Tekst::TWO_TEXTS)
        <div class="ts-kop ts-kop--duo">
            <x-site.strip-label :codes="$strip->codes" :text="$strip->label" class="an-rust" pill-class="an-tegel" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" class="k2 an-kop" emphasis />
        </div>
        <div class="ts-duo">
            <x-site.rich-text :html="$strip->tekst" field="tekst" class="rt--breed an-tekst" />
            <x-site.rich-text :html="$strip->tweede_tekst" field="tweede_tekst" class="rt--breed an-tekst" />
        </div>
        @include('strips.partials.text-button')
    @else
        <div class="ts-een">
            <div class="ts-kop">
                <x-site.strip-label :codes="$strip->codes" :text="$strip->label" class="an-rust" pill-class="an-tegel" />
                <x-made-cms::heading :heading="$strip->kop" field="kop" @class(['k1' => $isLarge, 'k2' => ! $isLarge, 'an-kop']) emphasis />
            </div>
            <x-site.rich-text :html="$strip->tekst" field="tekst" @class(['rt--breed' => ! $isLarge, 'an-tekst']) />
            @include('strips.partials.text-button')
        </div>
    @endif
</x-site.strip>
