<?php

namespace App\Services;

use App\Helpers\UrlValidation\Validators\HostValidator;
use App\Helpers\UrlValidation\Validators\IpValidator;
use App\Helpers\UrlValidation\Validators\SchemeValidator;
use App\Models\Link;
use App\Helpers\Base62IdParser;
use Illuminate\Support\Facades\DB;

class StoreLink
{
    public function execute(string $url): bool
    {
        $schemeCheck = new SchemeValidator();
        $hostCheck = new HostValidator();
        $ipCheck = new IpValidator();

        $schemeCheck->setNext($hostCheck)->setNext($ipCheck);

        $schemeCheck->handle($url);

        return DB::transaction(function () use ($url) {
            $nextLinkId = DB::select("SHOW TABLE STATUS LIKE 'links'")[0]->Auto_increment;

            $shortCode = Base62IdParser::encode($nextLinkId);

            $newLink = Link::create([
                'destination_url' => $url,
                'short_code' => $shortCode,
            ]);

            return true;
        });
    }
}
