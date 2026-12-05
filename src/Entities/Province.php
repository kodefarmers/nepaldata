<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Entities;

use KodeFarmers\NepalData\Queries\DistrictQuery;
use KodeFarmers\NepalData\Queries\LocalLevelQuery;

/** A province record with named IDs shared by both languages. */
final class Province extends Record
{
    public const KOSHI = 1;
    public const MADHESH = 2;
    public const BAGMATI = 3;
    public const GANDAKI = 4;
    public const LUMBINI = 5;
    public const KARNALI = 6;
    public const SUDURPASHCHIM = 7;

    /** Start a query restricted to this province's districts. */
    public function districts(): DistrictQuery
    {
        return $this->catalog->districts()->whereProvince($this->id());
    }

    /** Start a query across the local levels of every district in this province. */
    public function localLevels(): LocalLevelQuery
    {
        return $this->catalog->localLevels()->whereProvince($this->id());
    }
}
