<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Services\GetLinkTableData;
use App\Services\StoreLink;
use Exception;

class LinkController extends Controller
{
    public function createLink(StoreLinkRequest $request)
    {
        try {
            $url = $request->validated()['url'];
            $customAlias = $request->validated()['custom_alias'] ?? null;
            (new StoreLink)->execute($url, $customAlias);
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
