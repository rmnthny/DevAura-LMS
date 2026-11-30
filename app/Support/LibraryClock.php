<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/** Library dates follow the configured Manila timezone, not the app timezone. */
class LibraryClock
{
    public static function timezone(): string
    {
        return config('attendance.timezone');
    }

    public static function now(): Carbon
    {
        return now(self::timezone());
    }

    public static function date(): string
    {
        return self::now()->toDateString();
    }
}
