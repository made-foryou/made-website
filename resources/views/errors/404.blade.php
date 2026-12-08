{{--
    An address without a published page: Laravel shows this view for every
    404, the ones of the CMS (Route::madeCms) included.
--}}
<x-layouts.site :title="__('site.not_found.title')">
    <x-site.not-found />
</x-layouts.site>
