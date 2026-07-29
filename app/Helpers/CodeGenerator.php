<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class CodeGenerator
{
    public static function generate(
        string $table,
        string $column,
        string $prefix,
        int $length = 6
    ): string {

        $latest = DB::table($table)
            ->latest('id')
            ->value($column);

        if (!$latest) {
            return $prefix . str_pad(1, $length, '0', STR_PAD_LEFT);
        }

        $number = (int) substr($latest, strlen($prefix));

        return $prefix . str_pad(
            $number + 1,
            $length,
            '0',
            STR_PAD_LEFT
        );
    }
}