<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Internal;

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\LocalLevel;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\LocalLevelType;
use KodeFarmers\NepalData\Queries\DistrictQuery;
use KodeFarmers\NepalData\Queries\LocalLevelQuery;
use KodeFarmers\NepalData\Queries\ProvinceQuery;
use KodeFarmers\NepalData\RawData;
use UnexpectedValueException;

/**
 * Lazily index the bundled hierarchy for one language.
 *
 * @internal
 */
final class Catalog
{
    private RawData $raw;
    private string $language;
    private ?ProvinceQuery $provinces = null;
    private ?DistrictQuery $districts = null;
    private ?LocalLevelQuery $localLevels = null;

    /**
     * Use the shared raw source with a language the caller has validated.
     *
     * @param string $language One of the Language constants.
     */
    public function __construct(RawData $raw, string $language)
    {
        $this->raw = $raw;
        $this->language = $language;
    }

    /** Return the language inherited by every record built by this catalog. */
    public function language(): string
    {
        return $this->language;
    }

    /**
     * Build or reuse the province index in source order with stable package IDs.
     *
     * @throws UnexpectedValueException If a source province has no assigned ID.
     */
    public function provinces(): ProvinceQuery
    {
        if ($this->provinces === null) {
            $records = [];
            $ids = $this->indexNames(AdministrativeNames::PROVINCES);

            foreach (array_keys($this->raw->all($this->language)) as $name) {
                $id = self::resolveId($ids, $name);
                $records[$id] = new Province($this, $id, $name);
            }

            $this->provinces = new ProvinceQuery($records);
        }

        return $this->provinces;
    }

    /**
     * Build or reuse the district index, linking each district to its source province.
     *
     * @throws UnexpectedValueException If a source province or district has no assigned ID.
     */
    public function districts(): DistrictQuery
    {
        if ($this->districts === null) {
            $records = [];
            $hierarchy = $this->raw->all($this->language);
            $ids = $this->indexNames(AdministrativeNames::DISTRICTS);

            foreach ($this->provinces()->all() as $province) {
                foreach (array_keys($hierarchy[$province->name()]) as $name) {
                    $id = self::resolveId($ids, $name);
                    $records[$id] = new District($this, $id, $name, $province);
                }
            }

            $this->districts = new DistrictQuery($records);
        }

        return $this->districts;
    }

    /**
     * Build or reuse the local level index with snapshot-specific IDs.
     *
     * @throws UnexpectedValueException If a parent ID or classification is absent from the package maps.
     */
    public function localLevels(): LocalLevelQuery
    {
        if ($this->localLevels === null) {
            $records = [];
            $hierarchy = $this->raw->all($this->language);
            $types = array_flip(LocalLevelType::labels($this->language));

            foreach ($this->districts()->all() as $district) {
                foreach ($hierarchy[$district->province()->name()][$district->name()] as $label => $names) {
                    $type = $types[$label] ?? null;

                    if ($type === null) {
                        throw new UnexpectedValueException('Unknown source classification: ' . $label);
                    }

                    foreach ($names as $name) {
                        $id = count($records) + 1;
                        $records[$id] = new LocalLevel($this, $id, $name, $district, $type, $label);
                    }
                }
            }

            $this->localLevels = new LocalLevelQuery($records);
        }

        return $this->localLevels;
    }

    /**
     * Index stable IDs by exact source names so hierarchy order does not determine identity.
     *
     * @param array<int, array{string, string}> $namesById
     * @return array<string, int>
     */
    private function indexNames(array $namesById): array
    {
        $ids = [];

        foreach ($namesById as $id => [$english, $nepali]) {
            $ids[$this->language === Language::NEPALI ? $nepali : $english] = $id;
        }

        return $ids;
    }

    /**
     * Resolve a source name to its stable ID without inventing a fallback.
     *
     * @param array<string, int> $ids IDs keyed by source name.
     * @throws UnexpectedValueException If no ID is assigned to the name.
     */
    private static function resolveId(array $ids, string $name): int
    {
        if (!isset($ids[$name])) {
            throw new UnexpectedValueException('No package ID is assigned to ' . $name . '.');
        }

        return $ids[$name];
    }
}
