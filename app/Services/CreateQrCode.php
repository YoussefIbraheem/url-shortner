<?php

namespace App\Services;

use App\Enums\QrCodeStatus;
use App\Models\Link;
use App\Models\QrCode;
use Linkxtr\QrCode\Facades\QrCode as QrCodeGenerator;

class CreateQrCode
{
    public function execute(int $linkId): void
    {
        $link = Link::query()->findOrFail($linkId);
        $result = QrCodeGenerator::format('png')->size(300)->generate($link->destination_url);  // REFACTOR: Add these steps into an event handler to avoid blocking the request and improve performance
        $storedLocation = storage_path('app/public/qrcodes/' . $link->id . '.png');
        file_put_contents($storedLocation, $result);
        $qrCodeObj = QrCode::query()->create([
            'link_id' => $link->id,
            'object_key' => $storedLocation,
            'status' => QrCodeStatus::READY->value
        ]);
    }
}
