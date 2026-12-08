{{-- The one button under running text, as a primary button. --}}
@if ($strip->knop)
    <p class="ts-actie an-rust">
        <x-made-cms::link :link="$strip->knop['link']" field="knop" class="kn kn--primair">{{ $strip->knop['text'] }}</x-made-cms::link>
    </p>
@endif
