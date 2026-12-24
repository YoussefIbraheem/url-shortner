<?php

namespace App\Enums;

enum QrCodeStatus: string
{
    case PENDING = "pending";
    case READY = "ready";
}
