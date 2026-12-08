@props(['breadcrumb'])

{{-- The way back to the page above: its name with an arrow, an amber slash and the page itself. --}}
@if ($breadcrumb)
    <nav {{ $attributes->class('kruimel') }} aria-label="{{ __('site.breadcrumb') }}">
        <a class="kruimel-terug" href="{{ $breadcrumb->parent->url }}">
            <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M13 8 H3 M7 4 L3 8 L7 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" /></svg>
            {{ $breadcrumb->parent->title }}
        </a>
        <span class="kruimel-s" aria-hidden="true"></span>
        <span class="kruimel-hier" aria-current="page">{{ $breadcrumb->current }}</span>
    </nav>
@endif
