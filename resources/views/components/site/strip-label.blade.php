@props(['codes' => null, 'text' => null, 'field' => 'label', 'pillClass' => null])

{{--
    The label above a heading: the pill with the codes (StripFields::codes),
    then the capitals with an amber slash. pill-class goes to the pill alone,
    such as the animation of its own in a text strip.
--}}
@php($pill = is_string($codes) && $codes !== \App\Cms\Fields\StripFields::NO_CODES ? explode('/', $codes) : [])

@if ($pill !== [])
    <p {{ $attributes->class('label') }}>
        <x-site.pill :codes="$pill" :class="$pillClass" />
        @if (filled($text))
            <span class="lbl" data-cms-field="{{ $field }}"><x-site.slashed :text="$text" /></span>
        @endif
    </p>
@elseif (filled($text))
    <p {{ $attributes->class('lbl') }} data-cms-field="{{ $field }}"><x-site.slashed :text="$text" /></p>
@endif
