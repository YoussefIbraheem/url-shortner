<?php

use App\Services\GetLinkTableData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('returns database statistics for the links table', function () {
    $stats = (new GetLinkTableData)->execute();

    expect($stats)->toBeArray()
        ->and($stats['table_name'])->toBe('links')
        ->and(array_keys($stats))->toBe([
            'table_name',
            'data_length_bytes',
            'index_length_bytes',
            'row_count',
            'real_row_size',
            'assumed_5_year_storage',
            'actual_5_year_storage',
        ]);
});
