<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Facades;

use Illuminate\Support\Facades\Facade;
use KodeFarmers\NepalData\NepalData as Data;
use KodeFarmers\NepalData\Queries\DistrictQuery;
use KodeFarmers\NepalData\Queries\LocalLevelQuery;
use KodeFarmers\NepalData\Queries\ProvinceQuery;
use KodeFarmers\NepalData\RawData;

/**
 * Access NepalData through Laravel's shared container binding.
 *
 * @method static ProvinceQuery provinces(string $language = 'en') Query provinces in English (`en`) or Nepali (`ne`).
 * @method static DistrictQuery districts(string $language = 'en') Query districts in English (`en`) or Nepali (`ne`).
 * @method static LocalLevelQuery localLevels(string $language = 'en') Query local levels in English (`en`) or Nepali (`ne`).
 * @method static RawData raw() Access the original array views, including their original keys and order.
 *
 * @see Data
 */
final class NepalData extends Facade
{
    /**
     * Resolve the same service that Laravel injects by its class name.
     *
     * @return class-string<Data>
     */
    protected static function getFacadeAccessor(): string
    {
        return Data::class;
    }
}
