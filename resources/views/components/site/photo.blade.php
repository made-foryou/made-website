{{--
    A photo of the media library in the frame of the design (.foto), with the
    shape the strip gives it (App\View\Components\Site\Photo). The frame
    stands before the photo is in and breathes until it is, then the photo
    fades in (artboard Elementen / Foto's laden); the script in the layout
    marks the frame. When the photo does not load, the frame shows
    .foto-mislukt instead: for the eye only, as a screen reader has the alt
    text already.
--}}
@if (is_array($image))
    <div {{ $attributes->class(['foto', 'foto--beeld'])->merge(['style' => "aspect-ratio: {$ratio}"]) }}>
        <img
            src="{{ $image['url'] }}"
            @if ($image['srcset']) srcset="{{ $image['srcset'] }}" sizes="{{ $drawnSizes }}" @endif
            alt="{{ $image['alt'] }}"
            @if ($image['width'] && $image['height']) width="{{ $image['width'] }}" height="{{ $image['height'] }}" @endif
            @unless ($eager) loading="lazy" @endunless
            decoding="async"
            style="object-position: {{ round($image['focal']['x'] * 100, 2) }}% {{ round($image['focal']['y'] * 100, 2) }}%"
            @if ($field) data-cms-field="{{ $field }}" @endif
        >
        <div class="foto-mislukt" aria-hidden="true">
            <p class="lbl">{{ __('site.photo.failed') }}</p>
            @if (filled($image['alt']))
                <p class="foto-alt">{{ $image['alt'] }}</p>
            @endif
        </div>
    </div>
@endif
