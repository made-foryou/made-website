{{--
    A wide photo with the brand mark on its corner and a short description
    beside it, aligned to the bottom (App\Cms\Strips\Foto).
--}}
<x-site.strip :strip="$strip" class="fo">
    <div @class(['g', 'fo-g', 'is-foto-rechts' => $strip->fotokant === 'rechts'])>
        <div class="fo-beeld">
            <x-site.photo :image="$strip->foto" field="foto" sizes="(max-width: 760px) 100vw, 740px" />
            <span class="fo-merk" aria-hidden="true"><x-site.brand-mark :size="64" /></span>
        </div>

        <div class="fo-tekst">
            <x-site.strip-label :text="$strip->label" />

            @if (filled($strip->tekst))
                <p class="klein" data-cms-field="tekst">{!! nl2br(e($strip->tekst)) !!}</p>
            @endif
        </div>
    </div>
</x-site.strip>
