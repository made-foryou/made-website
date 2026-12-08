@props(['strip', 'ground' => null])

{{--
    The section of a strip, on the ground its editor chose (achtergrond): beige
    is the page itself, lichtbeige a band and donkergroen the dark theme. The
    slot "behind" holds shapes that lie behind the content column.
--}}
@php($ground ??= $strip->achtergrond ?? \App\Cms\Fields\StripFields::BEIGE)

<section {{ $attributes->class([
    'strook',
    'band' => $ground === \App\Cms\Fields\StripFields::LIGHT_BEIGE,
    'strook--donker op-donker' => $ground === \App\Cms\Fields\StripFields::DARK_GREEN,
]) }} data-cms-strip="{{ $strip->id }}">
    {{ $behind ?? '' }}

    <div class="wrap">
        {{ $slot }}
    </div>
</section>
