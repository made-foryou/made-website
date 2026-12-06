@props(['navigation'])

{{--
    The menu of a phone, over the whole screen: the nachtgroen of the menu button grows out over it. Each page with
    pages under it is a group that opens under its heading (resources/js/modules/header.js).
--}}
<div class="mmenu op-donker" id="m-menu" data-mobile-menu>
    <span class="mmenu-letters" aria-hidden="true">MA<br>DE</span>

    <div class="mmenu-in">
        <nav class="mmenu-nav" aria-label="{{ __('site.mobile_menu') }}">
            @foreach ($navigation->main as $item)
                @if ($item->groups !== [] || $item->links !== [])
                    <div class="mgroep" data-menu-group>
                        <button class="mhoofd" type="button" aria-expanded="false" aria-controls="m-menu-{{ $loop->index }}">
                            <span class="mhoofd-regel"><span>{{ $item->link->title }}</span></span>
                            <x-site.chevron :size="18" :stroke="1.6" />
                        </button>

                        <div class="msub" id="m-menu-{{ $loop->index }}">
                            <div class="msub-in">
                                @foreach ($item->groups as $group)
                                    <div class="msub-blok">
                                        <p class="label">
                                            <x-site.pill :codes="$group->codes" />
                                            <span class="lbl">{{ $group->label }}</span>
                                        </p>
                                        <ul>
                                            @foreach ($group->links as $link)
                                                <li><x-site.menu-link class="mlink" :link="$link" /></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach

                                @if ($item->groups !== [])
                                    <p class="msub-alle"><a class="kn-link" href="{{ $item->link->url }}">{{ __('site.all_services') }}</a></p>
                                @else
                                    <div class="msub-blok">
                                        <ul>
                                            @foreach ($item->links as $link)
                                                <li><x-site.menu-link class="mlink" :link="$link" with-description /></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mgroep">
                        <a class="mhoofd" href="{{ $item->link->url }}" @if ($item->link->isCurrent) aria-current="page" @endif>
                            <span class="mhoofd-regel"><span>{{ $item->link->title }}</span></span>
                        </a>
                    </div>
                @endif
            @endforeach
        </nav>

        <div class="mmenu-voet">
            <p class="k2">{!! __('site.meet') !!}</p>
            <a class="kn kn--primair" href="{{ $navigation->contactUrl }}">{{ __('site.contact_us') }}</a>
            <a class="kn-link" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
        </div>
    </div>
</div>
