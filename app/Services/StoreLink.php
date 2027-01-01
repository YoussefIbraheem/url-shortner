<?php

namespace App\Services;

use App\Helpers\Base62IdParser;
use App\Helpers\LinkValidation\Validators\HostValidator;
use App\Helpers\LinkValidation\Validators\IpValidator;
use App\Helpers\LinkValidation\Validators\SchemeValidator;
use App\Models\Link;
use App\Rules\LinkCustomAliasValidationRule;
use App\Rules\LinkExpirationRuleValidation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class StoreLink
{
    public function execute(string $link, ?string $customAlias = null, ?string $expired_at = null): bool|Throwable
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
                    throw ValidationException::withMessages([
                        'custom_alias' => [$message],
                    ]);
                });

                $shortCode = $customAlias;
            } else {
                $shortCode = Base62IdParser::encode($nextLinkId);
            }

            (new LinkExpirationRuleValidation())->validate('expired_at', $expired_at, function ($message) {
                throw ValidationException::withMessages([
                    'expired_at' => [$message],
                ]);
            });

            Link::create([
                'destination_url' => $link,
                'short_code' => $shortCode,
                'expired_at' => $expired_at,
            ]);

            return true;
        });
    }
}
