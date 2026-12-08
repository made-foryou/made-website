<?php

use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as Router;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

test('the pages of the cms are the last route, so they never catch a route of the site', function () {
    $getRoutes = collect(Router::getRoutes()->getRoutes())
        ->filter(fn (Route $route) => in_array('GET', $route->methods(), true))
        ->values();

    expect($getRoutes->last()?->uri())->toBe('{path?}');
});

test('a published page of the cms is served in the layout of the site', function () {
    Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']);

    $response = $this->get('/over-ons')
        ->assertOk()
        ->assertSee('<title>Over ons · MADE</title>', false)
        ->assertSee('<main', false);

    expect(htmlOf($response->getContent())->documentElement->getAttribute('lang'))->toBe('nl');
});

test('the home page is a page of the cms as well', function () {
    Page::factory()->published()->at('/')->create(['title' => 'Home']);

    $this->get('/')->assertOk();
});

test('an address without a published page is not found', function () {
    Page::factory()->at('/concept')->create(['title' => 'Concept']);

    $this->get('/concept')->assertNotFound();
    $this->get('/bestaat-niet')->assertNotFound();
});
