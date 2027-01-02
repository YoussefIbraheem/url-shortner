<?php

use App\Enums\LinkStatus;
use App\Models\Link;
use App\Models\User;

test('returns unauthorized for link routes without authentication', function () {
    $this->getJson('/api/links')->assertUnauthorized();
});

test('lists links for an authenticated user', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');
    $link = Link::factory()->create(['short_code' => 'listed']);

    $this->getJson('/api/links')
        ->assertOk()
        ->assertJsonPath('data.0.id', $link->id)
        ->assertJsonPath('data.0.short_code', 'listed');
});

test('returns a link by identifier', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');
    $link = Link::factory()->create(['short_code' => 'detail']);

    $this->getJson("/api/links/{$link->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $link->id)
        ->assertJsonPath('data.destination_url', $link->destination_url);
});

test('returns not found when the requested link does not exist', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');

    $this->getJson('/api/links/999')->assertNotFound();
});

test('creates a link from a valid request', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');

    $this->postJson('/api/links', [
        'url' => 'https://example.com',
        'expires_at' => '2035-01-01',
    ])
        ->assertOk()
        ->assertJson(['message' => 'Link added successfully']);

    $this->assertDatabaseHas('links', [
        'destination_url' => 'https://example.com',
        'expires_at' => '2035-01-01 00:00:00',
    ]);
});

test('returns validation errors when link creation has no url', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');

    $this->postJson('/api/links', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('url');

    $this->assertDatabaseCount('links', 0);
});

test('updates a link status from a valid request', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');
    $link = Link::factory()->create(['status' => LinkStatus::ACTIVE->value]);

    $this->patchJson("/api/links/{$link->id}", ['status' => LinkStatus::PAUSED->value])
        ->assertOk()
        ->assertJson(['message' => 'Link updated successfully']);

    $this->assertDatabaseHas('links', [
        'id' => $link->id,
        'status' => LinkStatus::PAUSED->value,
    ]);
});

test('returns validation errors for an unsupported link status', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');
    $link = Link::factory()->create(['status' => LinkStatus::ACTIVE->value]);

    $this->patchJson("/api/links/{$link->id}", ['status' => 'deleted'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('status');

    $this->assertDatabaseHas('links', [
        'id' => $link->id,
        'status' => LinkStatus::ACTIVE->value,
    ]);
});

test('returns storage statistics for an authenticated request', function () {
    $this->actingAs(User::factory()->create(), 'sanctum');

    $this->getJson('/api/db/stats')
        ->assertOk()
        ->assertJsonPath('table_stats.0.table_name', 'links')
        ->assertJsonStructure([
            'table_stats' => [[
                'table_name',
                'data_length_bytes',
                'index_length_bytes',
                'row_count',
                'real_row_size',
                'assumed_5_year_storage',
                'actual_5_year_storage',
            ]],
        ]);
});
