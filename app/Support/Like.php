<?php

namespace App\Support;

class Like
{
    /** Build a "contains" LIKE pattern that treats %, _ and \ in user input literally. */
    public static function contains(string $term): string
    {
        return '%'.addcslashes($term, '\\%_').'%';
    }
}
