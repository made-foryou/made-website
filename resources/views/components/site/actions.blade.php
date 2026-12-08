@props(['actions', 'field' => 'acties'])

{{-- Up to two actions, each a button with a style of its own: primair, secundair or tekstlink (Elementen / Knoppen). --}}
@if ($actions !== [])
    <div {{ $attributes->class('acties') }} data-cms-items="{{ $field }}">
        @foreach ($actions as $action)
            <x-made-cms::link
                :link="$action['knop']['link'] ?? null"
                field="knop"
                @class(['kn kn--primair' => $action['stijl'] === 'primair', 'kn kn--secundair' => $action['stijl'] === 'secundair', 'kn-link' => $action['stijl'] === 'tekstlink'])
            >{{ $action['knop']['text'] ?? '' }}</x-made-cms::link>
        @endforeach
    </div>
@endif
