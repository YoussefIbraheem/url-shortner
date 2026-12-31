<?php

namespace App\Services;

use App\Helpers\Base62IdParser;
use App\Helpers\LinkValidation\Validators\HostValidator;
use App\Helpers\LinkValidation\Validators\IpValidator;
use App\Helpers\LinkValidation\Validators\SchemeValidator;
use App\Models\Link;
use App\Rules\LinkCustomAliasValidationRule;
use Illuminate\Support\Facades\DB;

class StoreLink
{
    public function execute(string $link, ?string $customAlias = null,?string $expired_at = null): bool
    {
        $schemeCheck = new SchemeValidator();
        $hostCheck = new HostValidator();
        $ipCheck = new IpValidator();

        $schemeCheck->setNext($hostCheck)->setNext($ipCheck);

        $schemeCheck->handle($link);

        return DB::transaction(function () use ($link, $customAlias, $expired_at) {
            $nextLinkId = DB::select("SHOW TABLE STATUS LIKE 'links'")[0]->Auto_increment;

            if ($customAlias !== null) {

                (new LinkCustomAliasValidationRule())->validate('custom_alias', $customAlias, function ($message) {
                    throw new \Illuminate\Validation\ValidationException(
                        response()->json(['error' => $message], 422)
                    );
                });

                $shortCode = $customAlias;
            } else {
                $shortCode = Base62IdParser::encode($nextLinkId);
            }

            $newLink = Link::create([
                'destination_url' => $link,
                'short_code' => $shortCode,
                'expired_at' => $expired_at,
            ]);

            return true;
        });
    }
}
