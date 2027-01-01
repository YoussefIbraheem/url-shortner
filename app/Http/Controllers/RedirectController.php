<?php

namespace App\Http\Controllers;

class RedirectController extends Controller
{
    public function redirect(string $shortCode)
    {
        try {
            $destinationUrl = (new \App\Services\RedirectLink)->execute($shortCode);

            return redirect($destinationUrl);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                "error" => $e->errors()
            ], 422);
        }
    }
}
