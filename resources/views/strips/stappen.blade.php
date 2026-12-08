{{--
    A way of working in numbered steps (App\Cms\Strips\Stappen), in rows of
    three. On Home the steps are cards on a timeline with a dot for each.
--}}
@php($isHome = $strip->opzet === \App\Cms\Strips\Stappen::HOME)

<x-site.strip :strip="$strip" @class(['ss', 'ss--home' => $isHome])>
    <div class="ss-kop">
        <x-site.strip-label :codes="$strip->codes" :text="$strip->label" />
        <x-made-cms::heading :heading="$strip->kop" field="kop" class="k1" emphasis />

        @if (filled($strip->tekst))
            <p class="tekst" data-cms-field="tekst">{!! nl2br(e($strip->tekst)) !!}</p>
        @endif
    </div>

    @if ($isHome)
        <div class="tijdlijn" aria-hidden="true">
            @foreach ($strip->stappen as $step)
                <span class="tijdlijn-plek"><span class="punt"></span></span>
            @endforeach
        </div>

        <ol class="aanpak" data-cms-items="stappen">
            @foreach ($strip->stappen as $step)
                <li class="aanpak-kaart">
                    <span class="cijfer" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <x-made-cms::heading :heading="$step['titel']" field="titel" class="k3" />
                    <p class="klein" data-cms-field="tekst">{!! nl2br(e($step['tekst'])) !!}</p>
                </li>
            @endforeach
        </ol>
    @else
        <ol class="stappen" data-cms-items="stappen">
            @foreach ($strip->stappen as $step)
                <li class="stap">
                    <span class="nr" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }} <i>/</i></span>
                    <x-made-cms::heading :heading="$step['titel']" field="titel" class="k3" />
                    <p class="klein" data-cms-field="tekst">{!! nl2br(e($step['tekst'])) !!}</p>
                </li>
            @endforeach
        </ol>
    @endif
</x-site.strip>
