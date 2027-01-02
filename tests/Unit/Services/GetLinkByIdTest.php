<?php

use App\Models\Link;
use App\Services\GetLinkById;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('returns the link with the requested identifier', function () {
    $link = Link::factory()->create();

    expect((new GetLinkById)->execute($link->id)->is($link))->toBeTrue();
});

test('throws when the requested link does not exist', function () {
    expect(fn () => (new GetLinkById)->execute(999))
        ->toThrow(ModelNotFoundException::class);
});
