<?php

namespace App\Services;

class BarcodeService
{
    public function generate(): string
    {
        return (string) random_int(
            100000000000,
            999999999999
        );
    }
}