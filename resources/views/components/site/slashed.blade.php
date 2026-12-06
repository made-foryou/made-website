@props(['text'])

{{-- A text with " / " in it, such as "MA / SEO-specialist", with the slash in amber. --}}
@foreach (explode(' / ', $text) as $part)
    @if (! $loop->first)
        <span class="s">/</span>
    @endif
    {{ $part }}
@endforeach
