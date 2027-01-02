<?php

use App\Enums\LinkStatus;
use App\Models\Link;

test('redirects an active short code to its destination', function () {
    Link::factory()->create([
        'short_code' => 'go',
        'destination_url' => 'https://example.com/target',
        'status' => LinkStatus::ACTIVE->value,
        'expires_at' => '2035-01-01 00:00:00',
    ]);

    $this->get('/go')->assertRedirect('https://example.com/target');
});

test('returns validation errors when a short code does not exist', function () {
    $this->getJson('/unknown')->assertUnprocessable();
});

test('returns validation errors when a short code is paused', function () {
    Link::factory()->create([
        'short_code' => 'paused',
        'status' => LinkStatus::PAUSED->value,
    ]);

    $this->getJson('/paused')
        ->assertUnprocessable()
        ->assertJsonPath('error.custom_alias.0', 'The link is paused. The link is no longer valid for redirection.');
});
