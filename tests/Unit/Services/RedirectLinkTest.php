<?php

use App\Enums\LinkStatus;
use App\Models\Link;
use App\Services\RedirectLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('returns the destination for an active unexpired link', function () {
    Link::factory()->create([
        'short_code' => 'manual',
        'destination_url' => 'https://example.com/destination',
        'status' => LinkStatus::ACTIVE->value,
        'expires_at' => '2035-01-01 00:00:00',
    ]);

    expect((new RedirectLink)->execute('manual'))->toBe('https://example.com/destination');
});

test('rejects a missing short code', function () {
    expect(fn () => (new RedirectLink)->execute('unknown'))
        ->toThrow(ValidationException::class);
});

test('rejects a paused link', function () {
    Link::factory()->create([
        'short_code' => 'paused',
        'status' => LinkStatus::PAUSED->value,
    ]);

    expect(fn () => (new RedirectLink)->execute('paused'))
        ->toThrow(ValidationException::class);
});

test('rejects an expired link', function () {
    Link::factory()->create([
        'short_code' => 'expired',
        'expires_at' => '2020-01-01 00:00:00',
    ]);

    expect(fn () => (new RedirectLink)->execute('expired'))
        ->toThrow(ValidationException::class);
});
