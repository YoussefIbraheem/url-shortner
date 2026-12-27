<?php

use App\Services\AddUrl;
use Illuminate\Validation\ValidationException;

test('rejects localhost URLs', function () {
    try {
        (new AddUrl())->execute('http://localhost:8000');

        $this->fail('Expected localhost validation to fail.');
    } catch (ValidationException $exception) {
        expect($exception->errors())->toBe([
            'url' => ['Localhost or local network domains are not allowed.'],
        ]);
    }
});

test('rejects private IP addresses', function () {
    try {
        (new AddUrl())->execute('http://192.168.1.1');

        $this->fail('Expected private IP validation to fail.');
    } catch (ValidationException $exception) {
        expect($exception->errors())->toBe([
            'url' => ['Private or reserved IP addresses are not allowed.'],
        ]);
    }
});

test('continues through the validation chain for public URLs', function () {
    expect((new AddUrl())->execute('https://example.com'))->toBeTrue();
});
