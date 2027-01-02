<?php

use App\Enums\LinkStatus;
use App\Models\Link;
use App\Services\UpdateLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('updates the status and expiration while retaining the destination', function () {
    $link = Link::factory()->create([
        'destination_url' => 'https://example.com/original',
        'status' => LinkStatus::ACTIVE->value,
        'expires_at' => null,
    ]);

    $updatedLink = (new UpdateLink)->execute($link->id, LinkStatus::PAUSED, '2035-01-01');

    expect($updatedLink->status)->toBe(LinkStatus::PAUSED->value)
        ->and($updatedLink->destination_url)->toBe('https://example.com/original')
        ->and(str_starts_with((string) $updatedLink->expires_at, '2035-01-01'))->toBeTrue();
});

test('rejects an expiration date that is not in the future', function () {
    $link = Link::factory()->create(['expires_at' => null]);

    expect(fn () => (new UpdateLink)->execute($link->id, null, '2020-01-01'))
        ->toThrow(ValidationException::class);

    $this->assertDatabaseHas('links', [
        'id' => $link->id,
        'expires_at' => null,
    ]);
});
