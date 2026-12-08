@props(['container'])

{{--
    The cookie notice: asks a visitor once whether Google Tag Manager, with
    Google Analytics in it, may load. resources/js/modules/cookies.js shows it
    while there is no choice and loads the container only after "Akkoord";
    without scripts it stays hidden and nothing loads.
--}}
<section class="cookies" data-cookies="{{ $container }}" aria-labelledby="cookies-kop" hidden>
    <p class="lbl">{{ __('site.cookies.label') }}</p>
    <h2 id="cookies-kop" class="k3">{{ __('site.cookies.heading') }}</h2>
    <p class="klein">{{ __('site.cookies.text') }}</p>
    <p class="klein"><a class="kn-link" href="{{ url(config('site.privacy_path')) }}">{{ __('site.cookies.privacy') }}</a></p>
    <div class="cookies-knoppen">
        <button type="button" class="kn kn--primair" data-cookies-accept>{{ __('site.cookies.accept') }}</button>
        <button type="button" class="kn kn--secundair" data-cookies-refuse>{{ __('site.cookies.refuse') }}</button>
    </div>
</section>
