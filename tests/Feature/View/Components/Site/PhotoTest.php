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

it('keeps what a frame shows when its photo does not load out of the way of a screen reader', function () {
    $photo = Media::factory()->withVariants()->withAlt('Muriël en Menno zitten naast elkaar voor een raam')->create();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['hero', [
        'kop' => ['text' => 'Wij bouwen het'],
        'fotos' => [['foto' => $photo->id]],
    ]]]);

    $frame = htmlOf($this->get('/proef')->assertOk()->getContent())->querySelector('.hero .enkel .foto');

    expect($frame->querySelector('img')->getAttribute('alt'))->toBe('Muriël en Menno zitten naast elkaar voor een raam')
        ->and($frame->querySelector('.foto-mislukt')->getAttribute('aria-hidden'))->toBe('true')
        ->and(textsOf(htmlOf($frame->innerHTML), '.foto-mislukt p'))->toBe([
            'Foto niet geladen',
            'Muriël en Menno zitten naast elkaar voor een raam',
        ]);
});
