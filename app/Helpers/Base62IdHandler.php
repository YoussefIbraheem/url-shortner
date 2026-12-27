<?php

namespace App\Helpers;

use InvalidArgumentException;

class Base62IdHandler
{

    private static string $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';


    public static function encode(int $num): string
    {
        if ($num === 0) {
            return '0';
        }

        $encoded = '';

        while ($num > 0) {
            $remainder = $num % 62;
            $encoded = self::$chars[$remainder] . $encoded;
            $num = floor($num / 62);
        }

        return $encoded;
    }

    public static function decode(string $code): int
    {
        $decoded = 0;
        $codeLen = strlen($code);


        for ($i = 0; $i <= $codeLen; $i++) {
            $pos = strpos(self::$chars, $code[$i]);

            if ($pos === false) {
                throw new InvalidArgumentException("Invalid Base62 character: {$code[$i]}");
            }

            $decoded = ($decoded * 62) + $pos;
        }


        return $decoded;
    }
}
