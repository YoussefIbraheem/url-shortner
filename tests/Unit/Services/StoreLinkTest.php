<?php

use App\Models\Link;
use App\Services\StoreLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('creates a link with an id-based short code when no alias is provided', function () {
    $result = (new StoreLink)->execute('https://example.com', null, '2035-01-01');

    expect($result)->toBeTrue();
    $link = Link::query()->where('destination_url', 'https://example.com')->firstOrFail();

    expect($link->short_code)->toMatch('/^[A-Za-z0-9]+$/')
        ->and($link->expires_at)->not->toBeNull();
});

test('creates a link with its requested custom alias', function () {
    (new StoreLink)->execute('https://example.com/path', 'docs', '2035-01-01');

    $this->assertDatabaseHas('links', [
        'destination_url' => 'https://example.com/path',
        'short_code' => 'docs',
    ]);
});

test('rejects local destinations before creating a link', function () {
    try {
        (new StoreLink)->execute('http://localhost:8000');

        $this->fail('Expected localhost validation to fail.');
    } catch (ValidationException $exception) {
        expect($exception->errors())->toHaveKey('url');
        $this->assertDatabaseCount('links', 0);
    }
});

test('rejects destinations that do not use http or https', function () {
    expect(fn () => (new StoreLink)->execute('ftp://example.com'))
        ->toThrow(ValidationException::class);

    $this->assertDatabaseCount('links', 0);
});

test('rejects private IP destinations before creating a link', function () {
    expect(fn () => (new StoreLink)->execute('http://192.168.1.1'))
        ->toThrow(ValidationException::class);

    $this->assertDatabaseCount('links', 0);
});

test('rejects custom aliases with unsupported characters', function () {
    try {
        (new StoreLink)->execute('https://example.com', 'not valid');

        $this->fail('Expected custom alias validation to fail.');
    } catch (ValidationException $exception) {
        expect($exception->errors())->toHaveKey('custom_alias');
        $this->assertDatabaseCount('links', 0);
    }
});

test('rejects an expiration date that is not in the future', function () {
    expect(fn () => (new StoreLink)->execute('https://example.com', null, '2020-01-01'))
        ->toThrow(ValidationException::class);

    $this->assertDatabaseCount('links', 0);
});
