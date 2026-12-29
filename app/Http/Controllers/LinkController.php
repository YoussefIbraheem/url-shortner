<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Services\AddUrl;
use Illuminate\Support\Facades\DB;

class LinkController extends Controller
{
    public function addUrl(StoreLinkRequest $request)
    {
        $url = $request->validated()['url'];

        $service = (new AddUrl)->execute($url);
    }

    public function getTableData()
    {
        $bytesPerRecordEstimate = 500;
        $recordsPerDayEstimate = 3_333_333;
        $daysPerYear = 365;
        $forecastYears = 5;
        $forecastRecordCount = $recordsPerDayEstimate * $daysPerYear * $forecastYears;
        $assumedFiveYearStorage = $bytesPerRecordEstimate * $forecastRecordCount;

        $table = DB::table('information_schema.TABLES')
            ->select(
                'TABLE_NAME as table_name',
                'DATA_LENGTH as data_length_bytes',
                'INDEX_LENGTH as index_length_bytes',
                'TABLE_ROWS as row_count',
            )
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'links')
            ->first();

        if ($table !== null) {
            $dataLengthBytes = (int) $table->data_length_bytes;
            $indexLengthBytes = (int) $table->index_length_bytes;
            $rowCount = $table->row_count === null ? null : (int) $table->row_count;
            $realRowSize = $rowCount === null || $rowCount === 0
                ? null
                : round(($dataLengthBytes + $indexLengthBytes) / $rowCount, 2);

            $table = [
                'table_name' => $table->table_name,
                'data_length_bytes' => $dataLengthBytes,
                'index_length_bytes' => $indexLengthBytes,
                'row_count' => $rowCount,
                'real_row_size' => $realRowSize,
                'assumed_5_year_storage' => $assumedFiveYearStorage,
                'actual_5_year_storage' => $realRowSize === null
                    ? null
                    : $realRowSize * $forecastRecordCount,
            ];
        }

        return response()->json([
            'table_stats' => $table === null ? [] : [$table],
        ]);
    }
}
