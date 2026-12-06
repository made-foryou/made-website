@props(['link', 'withDescription' => false])

{{-- A link in a menu, marked when the visitor is on its page; in a submenu with its line under it. --}}
<a {{ $attributes->class(['actief' => $link->isCurrent]) }} href="{{ $link->url }}" @if ($link->isCurrent) aria-current="page" @endif>
    {{ $link->title }}
    @if ($withDescription && $link->description)
        <small><x-site.slashed :text="$link->description" /></small>
    @endif
</a>
