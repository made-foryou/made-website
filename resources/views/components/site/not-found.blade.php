{{--
    The page for an address without a page (App\View\Components\Site\NotFound,
    artboard 404 / Pagina niet gevonden). It opens as a hero does: the parts
    come in one after the other (components/beweging.css). The screen of the
    laptop shows the address the visitor asked for and search results that do
    lead somewhere.
--}}
<section class="strook hero top404">
    <span class="letters an-fade" aria-hidden="true">404</span>

    <div class="wrap">
        <div class="g hero-g top404-g">
            <div class="hero-tekst">
                <p class="lbl an-op"><x-site.slashed :text="__('site.not_found.label')" /></p>
                <x-made-cms::heading :heading="['text' => __('site.not_found.heading'), 'tag' => 'h1']" class="display an-kop" emphasis />
                <p class="intro an-op">{{ __('site.not_found.intro') }}</p>
                <p class="tekst an-op">{{ __('site.not_found.text') }}</p>
                <div class="acties hero-acties an-op">
                    <a class="kn kn--primair" href="{{ url('/') }}">{{ __('site.not_found.home') }}</a>
                    <a class="kn kn--secundair" href="{{ $servicesUrl }}">{{ __('site.not_found.services') }}</a>
                </div>
            </div>

            <div class="hero-media top404-beeld">
                <div class="laptop an-fade">
                    <div class="scherm">
                        <div class="scherm-in">
                            <div class="balkje" aria-hidden="true">
                                <i></i><i></i><i></i>
                                <span class="adres">{{ $host }}/<s>{{ $path }}</s></span>
                            </div>
                            <div class="zoek">
                                <svg viewBox="0 0 20 20" width="18" height="18" aria-hidden="true" focusable="false"><circle cx="8.5" cy="8.5" r="6" fill="none" stroke="currentColor" stroke-width="2" /><path class="zoek-steel" d="M13 13 L18 18" stroke-width="2.4" stroke-linecap="round" /></svg>
                                <span>{{ __('site.not_found.search') }}<span class="cursor" aria-hidden="true"></span></span>
                            </div>
                            <p class="telling">{{ __('site.not_found.count') }}</p>
                            <ul class="res" aria-label="{{ __('site.not_found.results_label') }}">
                                @foreach ($results as $result)
                                    <li>
                                        <p class="pad">
                                            <x-site.pill :codes="$result['codes']" />
                                            {{ $result['trail'] }}
                                        </p>
                                        <a href="{{ $result['url'] }}">{{ $result['title'] }}</a>
                                        <p>{{ $result['text'] }}</p>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="pagineer">
                                <span aria-hidden="true">M</span><span class="a" aria-hidden="true">a</span><span class="a" aria-hidden="true">a</span><span class="a" aria-hidden="true">a</span><span aria-hidden="true">DE</span>
                                <a href="{{ $servicesUrl }}">{{ __('site.not_found.more') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="basis" aria-hidden="true"></div>
                </div>

                @foreach ($people as $person)
                    <div @class(['wie-kaart', $loop->first ? 'wie-kaart--boven' : 'wie-kaart--onder', 'an-pop'])>
                        <span class="tegel" aria-hidden="true">{{ implode('/', $person['codes']) }}</span>
                        <p><b>{{ $person['name'] }}</b> {{ $person['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="strook band">
    <div class="wrap">
        <div class="alle-diensten-kop an-rust">
            <span class="balk" aria-hidden="true"></span>
            <x-made-cms::heading :heading="['text' => __('site.not_found.further'), 'tag' => 'h2']" class="k2" emphasis />
        </div>

        <x-site.service-groups :groups="$services" />
    </div>
</section>
