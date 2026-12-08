{{--
    Every service in its group, from the menus of the CMS, with the page the
    strip is on marked (App\Cms\Strips\AlleDiensten).
--}}
<x-site.strip :strip="$strip" class="alle-diensten-strook">
    <div class="alle-diensten-kop an-rust">
        <span class="balk" aria-hidden="true"></span>
        <x-made-cms::heading :heading="$strip->kop" field="kop" class="k2" emphasis />
    </div>

    <div class="g alle-diensten">
        @foreach ($strip->groepen as $group)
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
</x-site.strip>
