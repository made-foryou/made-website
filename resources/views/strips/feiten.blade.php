{{-- Up to three facts in a row (App\Cms\Strips\Feiten), each with an amber bar before it. --}}
<x-site.strip :strip="$strip" class="feiten-strook">
    <div class="feiten" data-cms-items="feiten">
        @foreach ($strip->feiten as $fact)
            <div class="feit an-rust">
                <p class="lbl" data-cms-field="label">{{ $fact['label'] }}</p>
                <p class="kt" data-cms-field="tekst">{{ $fact['tekst'] }}</p>
            </div>
        @endforeach
    </div>
</x-site.strip>
