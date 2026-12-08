@props(['image', 'field' => null, 'sizes' => '100vw', 'eager' => false])

{{--
    A photo of the media library in the frame of the design (.foto), cut to
    the frame around its focal point. The frame gives it its shape; without
    an image there is no frame either.
--}}
@if (is_array($image))
    <div {{ $attributes->class(['foto', 'foto--beeld']) }}>
        <img
            src="{{ $image['url'] }}"
            @if ($image['srcset']) srcset="{{ $image['srcset'] }}" sizes="{{ $sizes }}" @endif
            alt="{{ $image['alt'] }}"
            @if ($image['width'] && $image['height']) width="{{ $image['width'] }}" height="{{ $image['height'] }}" @endif
            @unless ($eager) loading="lazy" @endunless
            decoding="async"
            style="object-position: {{ round($image['focal']['x'] * 100, 2) }}% {{ round($image['focal']['y'] * 100, 2) }}%"
            @if ($field) data-cms-field="{{ $field }}" @endif
        >
    </div>
@endif
