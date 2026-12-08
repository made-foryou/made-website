{{--
    Questions that fold open to their answer (App\Cms\Strips\Vragen), marked
    up as a schema.org FAQPage for search engines.
--}}
<x-site.strip :strip="$strip" class="vragen">
    <div class="vragen-kop an-rust">
        <span class="balk" aria-hidden="true"></span>
        <x-made-cms::heading :heading="$strip->kop" field="kop" class="k2" emphasis />
    </div>

    <div class="faqlijst" itemscope itemtype="https://schema.org/FAQPage" data-cms-items="vragen">
        @foreach ($strip->vragen as $question)
            <details class="faq an-rust" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                <summary itemprop="name" data-cms-field="vraag">{{ $question['vraag'] }}</summary>
                <div class="antw" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                    <x-site.rich-text :html="$question['antwoord']" field="antwoord" itemprop="text" />
                </div>
            </details>
        @endforeach
    </div>
</x-site.strip>
