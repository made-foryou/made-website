{{--
    A page of the CMS (Route::madeCms in routes/web.php). Every strip renders
    with its own view in resources/views/strips. In the edit mode of the CMS
    (?made-cms=edit) the page can be a draft, and the strips are the draft.
--}}
<x-layouts.site :page="$page">
    <x-made-cms::strips :page="$page" />
</x-layouts.site>
