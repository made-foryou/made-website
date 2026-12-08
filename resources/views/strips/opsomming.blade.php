{{--
    A row of services or subjects beside a photo (App\Cms\Strips\Opsomming).
    On Home the pill holds a number, the codes stand as big letters behind the
    strip and on the photo, and the rows are larger.
--}}
@php
    $isHome = $strip->opzet === \App\Cms\Strips\Opsomming::HOME;
    $codes = is_string($strip->codes) && $strip->codes !== \App\Cms\Fields\StripFields::NO_CODES ? $strip->codes : null;
    $photoLeft = $strip->fotokant === 'links';
@endphp

@if ($isHome)
    <x-site.strip :strip="$strip" @class(['os', 'os--home', 'is-foto-links' => $photoLeft])>
        @if ($codes)
            <x-slot:behind>
                <span @class(['letters', 'an-sfeer' => $photoLeft, 'an-sfeer-l' => ! $photoLeft]) aria-hidden="true">{{ str_replace('/', '', $codes) }}</span>
            </x-slot:behind>
        @endif

        <div @class(['g', 'os-home-g', 'is-foto-links' => $photoLeft])>
            <div class="os-home-kop">
                @if (filled($strip->nummer) || filled($strip->label))
                    <p class="label an-op">
                        @if (filled($strip->nummer))
                            <span class="label-pil" data-cms-field="nummer">{{ $strip->nummer }}</span>
                        @endif
                        @if (filled($strip->label))
                            <span class="lbl" data-cms-field="label"><x-site.slashed :text="$strip->label" /></span>
                        @endif
                    </p>
                @endif
                <x-made-cms::heading :heading="$strip->kop" field="kop" class="k1 os-home-titel an-op" emphasis />

                @if ($strip->foto)
                    <div class="os-home-beeld">
                        <span @class(['hs', 'an-pil-op' => $photoLeft, 'an-pil-neer' => ! $photoLeft]) aria-hidden="true"></span>
                        <x-site.photo :image="$strip->foto" field="foto" class="an-fade" :ratio="4 / 3" sizes="(max-width: 760px) 100vw, 460px" />
                        @if ($codes)
                            <span class="tegel an-pop" aria-hidden="true">{{ $codes }}</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="os-home-lijst" data-cms-items="rijen">
                @foreach ($strip->rijen as $row)
                    <article class="rij rij--groot an-op">
                        <span class="vslash" aria-hidden="true"></span>
                        <div class="rij-inhoud">
                            <x-made-cms::heading :heading="$row['titel']" field="titel" class="k2" emphasis />
                            @if (filled($row['tekst']))
                                <p class="tekst" data-cms-field="tekst">{!! nl2br(e($row['tekst'])) !!}</p>
                            @endif
                            @if ($row['knop'])
                                <p><x-made-cms::link :link="$row['knop']['link']" field="knop" class="kn-link">{{ $row['knop']['text'] }}</x-made-cms::link></p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </x-site.strip>
@else
    <x-site.strip :strip="$strip" class="os">
        <div class="os-kop an-rust">
            <x-site.strip-label :codes="$strip->codes" :text="$strip->label" />
            <x-made-cms::heading :heading="$strip->kop" field="kop" class="k1" emphasis />
        </div>

        <div @class(['g', 'os-g', 'is-foto-links' => $photoLeft, 'os-g--zonder-foto' => ! $strip->foto])>
            <div class="os-lijst" data-cms-items="rijen">
                @foreach ($strip->rijen as $row)
                    <article class="dienst an-rust">
                        <x-made-cms::heading :heading="$row['titel']" field="titel" class="k3" emphasis />
                        @if (filled($row['tekst']))
                            <p class="klein" data-cms-field="tekst">{!! nl2br(e($row['tekst'])) !!}</p>
                        @endif
                        @if ($row['knop'])
                            <p class="meer"><x-made-cms::link :link="$row['knop']['link']" field="knop" class="kn-link">{{ $row['knop']['text'] }}</x-made-cms::link></p>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($strip->foto)
                <div class="os-foto">
                    <x-site.photo :image="$strip->foto" field="foto" class="an-fade" :ratio="4 / 5" sizes="(max-width: 760px) 100vw, 460px" />
                </div>
            @endif
        </div>
    </x-site.strip>
@endif
