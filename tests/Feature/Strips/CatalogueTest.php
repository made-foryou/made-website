<?php

use Made\CmsPackage\Content\Strips\StripType;
use Made\CmsPackage\Content\Strips\StripTypes;
use Made\CmsPackage\Http\Cms\StripPreview;

test('every strip type shows a picture of itself in the catalogue of the CMS', function () {
    $withoutPicture = array_values(array_map(
        fn (StripType $type): string => $type->key(),
        array_filter(app(StripTypes::class)->all(), fn (StripType $type): bool => StripPreview::of($type->preview()) === null),
    ));

    expect(app(StripTypes::class)->all())->toHaveCount(11)
        ->and($withoutPicture)->toBe([]);
});
