@props(['size' => 44])

{{-- The brand mark: a nachtgroen tile with the amber slash of the logo. --}}
<svg viewBox="0 0 120 120" width="{{ $size }}" height="{{ $size }}" aria-hidden="true" focusable="false" {{ $attributes->class('beeldmerk') }}>
    <rect class="beeldmerk-tegel" width="120" height="120" rx="34" />
    <path class="beeldmerk-streep" d="M45 92 L75 28" fill="none" stroke-width="21" stroke-linecap="round" />
</svg>
