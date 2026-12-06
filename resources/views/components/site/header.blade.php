@props(['navigation'])

{{--
    The header lies over the top of the page and floats once the page scrolls (resources/js/modules/header.js).
    Under Diensten open the groups of services, under any other page with pages under it a submenu.
    Below 760px the menu button opens the same menus over the whole screen.
--}}
<header class="kop" data-header>
    <div class="wrap">
        <div class="navbalk">
            <a class="logo" href="{{ url('/') }}" aria-label="{{ __('site.home') }}" data-island>
                <x-site.logo />
            </a>

            <nav aria-label="{{ __('site.main_menu') }}" data-island>
                @foreach ($navigation->main as $item)
                    @if ($item->groups !== [] || $item->links !== [])
                        <div @class(['sub', 'sub--diensten' => $item->groups !== []])>
                            <a @class(['n', 'actief' => $item->link->isActive]) href="{{ $item->link->url }}"
                               aria-haspopup="true" aria-expanded="false" @if ($item->link->isCurrent) aria-current="page" @endif>
                                {{ $item->link->title }}
                                <x-site.chevron />
                            </a>

                            @if ($item->groups !== [])
                                <ul class="submenu mega">
                                    @foreach ($item->groups as $group)
                                        <li>
                                            <p class="mega-kop">
                                                <span class="tegel mega-tegel" aria-hidden="true">{{ implode('', $group->codes) }}</span>
                                                {{ $group->label }}
                                            </p>
                                            <ul>
                                                @foreach ($group->links as $link)
                                                    <li><x-site.menu-link :link="$link" /></li>
                                                @endforeach
                                                @if ($loop->last)
                                                    <li><a class="mega-alle" href="{{ $item->link->url }}">{{ __('site.all_services') }}</a></li>
                                                @endif
                                            </ul>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="submenu">
                                    @foreach ($item->links as $link)
                                        <li><x-site.menu-link :link="$link" with-description /></li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @else
                        <a @class(['n', 'actief' => $item->link->isActive]) href="{{ $item->link->url }}"
                           @if ($item->link->isCurrent) aria-current="page" @endif>{{ $item->link->title }}</a>
                    @endif
                @endforeach

                <a class="kn kn--primair" href="{{ $navigation->contactUrl }}">{{ __('site.contact') }}</a>
            </nav>

            <button class="mknop" type="button" aria-expanded="false" aria-controls="m-menu"
                    aria-label="{{ __('site.open_menu') }}" data-menu-button
                    data-label-open="{{ __('site.open_menu') }}" data-label-close="{{ __('site.close_menu') }}">
                <span class="mknop-tekst" aria-hidden="true"><span>{{ __('site.menu') }}</span><span>{{ __('site.close') }}</span></span>
                <span class="mknop-icoon" aria-hidden="true"><i></i><i></i></span>
            </button>

            <span class="nav-voortgang" aria-hidden="true"></span>
        </div>
    </div>

    <x-site.mobile-menu :navigation="$navigation" />
</header>
