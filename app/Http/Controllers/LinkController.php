<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Services\GetLinkTableData;
use App\Services\StoreLink;
use Exception;
use Illuminate\Validation\ValidationException;

class LinkController extends Controller
{
    public function createLink(StoreLinkRequest $request)
    {
        try {
            $link = $request->validated()['url'];
            $customAlias = $request->validated()['custom_alias'] ?? null;
            $expiredAt = $request->validated()['expired_at'] ?? null;
            (new StoreLink)->execute($link, $customAlias, $expiredAt);
            return response()->json([
                "message" => "Link added successfully"
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                "error" => $e->errors()
            ], 422);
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
