@props(['groups'])

{{--
    Every service in its group (App\Navigation\Data\MenuGroup), with the
    page the visitor is on in amber: in the strip Alle diensten and under the
    404.
--}}
<div {{ $attributes->class(['g', 'alle-diensten']) }}>
    @foreach ($groups as $group)
        @php($name = $group->person ? "{$group->label} / {$group->person}" : $group->label)
        <nav class="an-rust" aria-label="{{ $name }}">
            <p class="label">
                <x-site.pill :codes="$group->codes" />
                <span class="lbl"><x-site.slashed :text="$name" /></span>
            </p>
            <ul class="links">
                @foreach ($group->links as $link)
                    <li>
                        <a href="{{ $link->url }}" @if ($link->isCurrent) class="actief" aria-current="page" @endif>{{ $link->title }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endforeach
</div>
