<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Services\AddUrl;
use App\Services\GetLinkTableData;
use Exception;

class LinkController extends Controller
{
    public function addUrl(StoreLinkRequest $request)
    {
        try {
            $url = $request->validated()['url'];
            (new AddUrl)->execute($url);
            return response()->json([
                "message" => "Link added successfully"
            ]);
        } catch (Exception $e) {
            return response()->json(["error" => $e]);
        }
    }

    public function getTableData()
    {
        try {
            $table = (new GetLinkTableData)->execute();

            return response()->json([
                'table_stats' => $table === null ? [] : [$table],
            ]);
        } catch (Exception $e) {
            return response()->json(["error" => $e]);
        }
    }
}
