<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['beweging' => $moves])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @if ($page)
            <x-made-cms::meta :page="$page" />
        @elseif ($title)
            <title>{{ $title }}</title>
        @endif

        {{-- The brand mark: the .ico for a browser without SVG, and full bleed for a home screen, which rounds it itself. --}}
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

        {{-- The scripts only add to what works without them: the menu button of a phone shows only with them. --}}
        <script>document.documentElement.classList.add('js');</script>

        {{--
            A photo breathes in its frame until it is in, and then fades in (strips/strook.css). This marks the frame
            of a photo that came in or failed, listening from before the first photo: a module runs only once the page
            is read, and on a slow connection the photo would show half by then.
        --}}
        <script>
            for (const type of ['load', 'error']) {
                document.addEventListener(type, ({ target }) => {
                    if (target instanceof HTMLImageElement && target.matches('.foto > img')) {
                        target.parentElement.classList.toggle('is-geladen', type === 'load');
                        target.parentElement.classList.toggle('is-mislukt', type === 'error');
                    }
                }, true);
            }
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @if ($tagManager)
            <x-site.cookie-notice :container="$tagManager" />
        @endif

        <div class="pg">
            <a class="naar-inhoud kn kn--primair" href="#inhoud">{{ __('site.skip_to_content') }}</a>

            <x-site.header :navigation="$navigation" />

            <main id="inhoud">
                {{ $slot }}
            </main>

            <x-site.footer :navigation="$navigation" :cookies="$tagManager !== null" />
        </div>

    </body>
</html>
