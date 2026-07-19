<?php

declare(strict_types=1);

namespace Kodefarmers\NepalData\Facades;

use Illuminate\Support\Facades\Facade;

class NepalData extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'NepalData';
    }
}
