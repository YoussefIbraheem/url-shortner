<?php

namespace App\Http\Controllers;

use App\Enums\LinkStatus;
use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Http\Resources\LinkResource;
use App\Services\GetLinkTableData;
use App\Services\ListLinks;
use App\Services\StoreLink;
use App\Services\UpdateLink;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class LinkController extends Controller
{
    public function listLinks()
    {
        try {
            $links = (new ListLinks)->execute();

            return LinkResource::collection($links);
        } catch (Exception $e) {
            return response()->json(["error" => $e]);
        }
    }

    public function getLinkById(int $id)
    {
        try {
            $link = (new \App\Services\GetLinkById)->execute($id);

            return new LinkResource($link);
        } catch (ModelNotFoundException $e) {
            abort(404);
        } catch (Exception $e) {
            return response()->json(["error" => $e]);
        }
    }

    public function createLink(StoreLinkRequest $request)
    {
        try {
            $link = $request->validated()['url'];
            $customAlias = $request->validated()['custom_alias'] ?? null;
            $expiresAt = $request->validated()['expires_at'] ?? null;
            (new StoreLink)->execute($link, $customAlias, $expiresAt);
            return response()->json([
                "message" => "Link added successfully"
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                "error" => $e->errors()
            ], 422);
        }
    }

    public function updateLink(int $id, UpdateLinkRequest $request)
    {
        try {
            $validated = $request->validated();
            $expiresAt = $validated['expires_at'] ?? null;
            $status = isset($validated['status']) ? LinkStatus::from($validated['status']) : null;
            (new UpdateLink)->execute($id, $status, $expiresAt);
            return response()->json([
                "message" => "Link updated successfully"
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
