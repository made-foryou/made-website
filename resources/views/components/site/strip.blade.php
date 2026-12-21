@props(['strip', 'ground' => null])

{{--
    The section of a strip, on the ground its editor chose (achtergrond): beige
    is the page itself, lichtbeige a band and donkergroen the dark theme. The
    slot "behind" holds shapes that lie behind the content column. Its id is
    the anchor of the strip, where a link to the strip lands.
--}}
@php($ground ??= $strip->achtergrond ?? \App\Cms\Fields\StripFields::BEIGE)

<section {{ $attributes->class([
    'strook',
    'band' => $ground === \App\Cms\Fields\StripFields::LIGHT_BEIGE,
    'strook--donker op-donker' => $ground === \App\Cms\Fields\StripFields::DARK_GREEN,
]) }} data-cms-strip="{{ $strip->id }}" id="{{ $strip->anchor }}">
    {{ $behind ?? '' }}

    <div class="wrap">
        {{ $slot }}
    </div>
</section>
