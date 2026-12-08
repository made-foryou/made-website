@props(['navigation', 'cookies' => false])

{{--
    The footer of every page: the word mark and an invitation to get in touch, a column per group of services and per
    menu of the site, the addresses to mail and the details of the company. It comes in once it scrolls into view
    (resources/js/modules/footer.js); without scripts it simply stands there.
--}}
<footer class="voet op-donker" data-footer>
    <div class="wrap">
        <div class="voet-kop">
            <div class="voet-merk">
                <span class="voet-logo">
                    <x-site.logo :width="220" :height="44" label="MADE" />
                    <span class="voet-tagline">{{ __('site.tagline') }}</span>
                </span>
                <p class="voet-payoff">{{ __('site.pay_off') }}</p>
            </div>

            <div class="voet-roep">
                <p class="k2">{!! __('site.meet') !!}</p>
                <a class="kn kn--primair" href="{{ $navigation->contactUrl }}">{{ __('site.contact_us') }}</a>
            </div>
        </div>

        <div class="g voet-g">
            @foreach ($navigation->services as $group)
                <nav class="voet-kol" aria-label="{{ $group->label }}">
                    <p class="label">
                        <x-site.pill :codes="$group->codes" />
                        <span class="lbl">
                            {{ $group->label }}
                            @if ($group->person)
                                <span class="s">/</span> {{ $group->person }}
                            @endif
                        </span>
                    </p>
                    <ul class="voet-links">
                        @foreach ($group->links as $link)
                            <li><x-site.menu-link :link="$link" /></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach

            @foreach ($navigation->siteMenus as $menu)
                <nav @class(['voet-kol', 'voet-kol--site' => $loop->first]) aria-label="{{ $menu->label }}">
                    <p class="lbl voet-lbl">{{ $menu->label }}</p>
                    <ul class="voet-links">
                        @foreach ($menu->links as $link)
                            <li><x-site.menu-link :link="$link" /></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
        </div>

        <div class="g voet-contact">
            <div class="voet-cel">
                <p class="lbl">{{ __('site.footer.general') }}</p>
                <a class="kn-link" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
            </div>

            @foreach ($navigation->services as $group)
                @if ($group->email)
                    <div class="voet-cel">
                        <p class="lbl">
                            {{ $group->label }}
                            @if ($group->person)
                                <span class="s">/</span> {{ $group->person }}
                            @endif
                        </p>
                        <a class="kn-link" href="mailto:{{ $group->email }}">{{ $group->email }}</a>
                    </div>
                @endif
            @endforeach

            <div class="voet-cel">
                <p class="lbl">{{ __('site.footer.address') }}</p>
                <p class="klein">
                    @foreach (config('site.address') as $line)
                        {{ $line }}@if (! $loop->last)<br>@endif
                    @endforeach
                </p>
            </div>
        </div>

        <div class="voet-onder">
            <p class="voet-gegevens">
                <span class="voet-deel">© {{ __('site.footer.company') }} <span class="s">/</span> {{ now()->year }}</span>
                <span class="voet-punt" aria-hidden="true">·</span>
                <span class="voet-deel">{{ __('site.footer.kvk', ['number' => config('site.kvk')]) }}</span>
                <span class="voet-punt" aria-hidden="true">·</span>
                <span class="voet-deel">{{ __('site.footer.btw', ['number' => config('site.btw')]) }}</span>
                <span class="voet-punt" aria-hidden="true">·</span>
                <a class="voet-deel voet-link" href="{{ url(config('site.privacy_path')) }}">{{ __('site.footer.privacy') }}</a>
                @if ($cookies)
                    {{-- Shown by resources/js/modules/cookies.js: without scripts there is nothing to choose. --}}
                    <span class="voet-cookies" data-cookies-open hidden>
                        <span class="voet-punt" aria-hidden="true">·</span>
                        <button type="button" class="voet-deel voet-link">{{ __('site.cookies.settings') }}</button>
                    </span>
                @endif
            </p>
            <p class="voet-slogan"><x-site.slashed :text="__('site.footer.slogan')" /></p>
        </div>
    </div>
</footer>
