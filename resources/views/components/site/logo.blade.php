@props(['width' => 150, 'height' => 30, 'label' => null])

{{-- The word mark of MADE. Its colours follow the theme (components/logo.css); with a label it is an image of its own. --}}
<svg viewBox="0 0 495 100" width="{{ $width }}" height="{{ $height }}" focusable="false"
     @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    <g class="logo-inkt" fill="none" stroke-width="22" stroke-linecap="round" stroke-linejoin="round">
        <path d="M11 89 L11 11 L48 57 L85 11 L85 89" />
        <path d="M123 89 L155 11 L187 89" />
        <path d="M133 65 L177 65" />
        <path d="M313 89 L313 11 L346 11 C369 11 380 29 380 50 C380 71 369 89 346 89 Z" />
        <path d="M484 11 L418 11 L418 89 L484 89" />
        <path d="M418 50 L470 50" />
    </g>
    <path class="logo-slash" d="M236 89 L264 11" fill="none" stroke-width="22" stroke-linecap="round" stroke-linejoin="round" />
</svg>
