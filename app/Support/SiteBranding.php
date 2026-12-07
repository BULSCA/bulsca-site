<?php

namespace App\Support;

class SiteBranding
{
    public static function isChristmasSeason(): bool
    {
        return now('Europe/London')->month === 12;
    }

    public static function logoPath(): string
    {
        return self::isChristmasSeason()
            ? '/storage/logo/blogo-christmas.png'
            : '/storage/logo/blogo.png';
    }
}
