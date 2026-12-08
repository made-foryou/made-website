{{--
    Every service in its group, from the menus of the CMS, with the page the
    strip is on marked (App\Cms\Strips\AlleDiensten).
--}}
<x-site.strip :strip="$strip" class="alle-diensten-strook">
    <div class="alle-diensten-kop an-rust">
        <span class="balk" aria-hidden="true"></span>
        <x-made-cms::heading :heading="$strip->kop" field="kop" class="k2" emphasis />
    </div>

    <x-site.service-groups :groups="$strip->groepen" />
</x-site.strip>
