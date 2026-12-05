<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData;

use InvalidArgumentException;
use KodeFarmers\NepalData\Internal\Catalog;
use KodeFarmers\NepalData\Queries\DistrictQuery;
use KodeFarmers\NepalData\Queries\LocalLevelQuery;
use KodeFarmers\NepalData\Queries\ProvinceQuery;

/** Entry point for Nepal's bundled administrative data. */
final class NepalData
{
    private ?RawData $raw = null;

    /** @var array<string, Catalog> */
    private array $catalogs = [];

    /**
     * Start an unfiltered province query in the selected language.
     *
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function provinces(string $language = Language::ENGLISH): ProvinceQuery
    {
        return $this->catalog($language)->provinces();
    }

    /**
     * Start an unfiltered district query in the selected language.
     *
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function districts(string $language = Language::ENGLISH): DistrictQuery
    {
        return $this->catalog($language)->districts();
    }

    /**
     * Start an unfiltered query across all four local level classifications.
     *
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function localLevels(string $language = Language::ENGLISH): LocalLevelQuery
    {
        return $this->catalog($language)->localLevels();
    }

    /** Access the original v1 views with their keys, values, and ordering intact. */
    public function raw(): RawData
    {
        return $this->raw ??= new RawData();
    }

    /**
     * Reuse one catalog per language so lookups share the same records and indexes.
     *
     * @throws InvalidArgumentException If the language is unsupported.
     */
    private function catalog(string $language): Catalog
    {
        Language::validate($language);

        return $this->catalogs[$language] ??= new Catalog($this->raw(), $language);
    }
}
