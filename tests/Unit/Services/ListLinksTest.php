<?php

use App\Models\Link;
use App\Services\ListLinks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('returns a paginated collection of links', function () {
    Link::factory()->count(11)->create();

    $links = (new ListLinks)->execute();

    expect($links->count())->toBe(10)
        ->and($links->total())->toBe(11)
        ->and($links->perPage())->toBe(10);
});
