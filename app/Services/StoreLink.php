<?php

namespace App\Services;

use App\Helpers\Base62IdParser;
use App\Helpers\LinkValidation\Validators\HostValidator;
use App\Helpers\LinkValidation\Validators\IpValidator;
use App\Helpers\LinkValidation\Validators\SchemeValidator;
use App\Models\Link;
use App\Rules\CustomAliasValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class StoreLink
{
    public function execute(string $url, ?string $customAlias = null): bool
    {
        $schemeCheck = new SchemeValidator();
        $hostCheck = new HostValidator();
        $ipCheck = new IpValidator();

        $schemeCheck->setNext($hostCheck)->setNext($ipCheck);

        $schemeCheck->handle($url);

        return DB::transaction(function () use ($url, $customAlias) {
            $nextLinkId = DB::select("SHOW TABLE STATUS LIKE 'links'")[0]->Auto_increment;

            if ($customAlias !== null) {

                (new CustomAliasValidationRule())->validate('custom_alias', $customAlias, function ($message) {
                    throw new \Illuminate\Validation\ValidationException(
                        response()->json(['error' => $message], 422)
                    );
                });

                $shortCode = $customAlias;
            } else {
                $shortCode = Base62IdParser::encode($nextLinkId);
            }

            $newLink = Link::create([
                'destination_url' => $url,
                'short_code' => $shortCode,
            ]);

            return true;
        });
    }
}
