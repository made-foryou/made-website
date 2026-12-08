<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

it('asks the browser for a photo as wide as the frame draws it', function (int $width, int $height, string $sizes) {
    $photo = Media::factory()->withVariants()->create(['width' => $width, 'height' => $height]);

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['hero', [
        'kop' => ['text' => 'Wij bouwen het'],
        'fotos' => [['foto' => $photo->id]],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector('.hero .enkel img')->getAttribute('sizes'))->toBe($sizes);
})->with([
    'a lying photo, drawn wider than its standing frame' => [1920, 1280, '(max-width: 760px) calc(100vw * 1.875), calc(440px * 1.875)'],
    'a standing photo, as wide as its frame' => [1280, 1920, '(max-width: 760px) 100vw, 440px'],
]);
