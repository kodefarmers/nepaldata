<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Entities;

use KodeFarmers\NepalData\Internal\Catalog;

/** A municipality, metropolitan city, sub-metropolitan city, or rural municipality. */
final class LocalLevel extends Record
{
    private District $district;
    private string $type;
    private string $typeLabel;

    /**
     * Create a local level with its source label and normalized classification.
     *
     * @internal
     * @throws \LogicException If the record is already initialized.
     */
    public function __construct(Catalog $catalog, int $id, string $name, District $district, string $type, string $typeLabel)
    {
        parent::__construct($catalog, $id, $name);

        $this->district = $district;
        $this->type = $type;
        $this->typeLabel = $typeLabel;
    }

    /** Return the parent district in this record's language. */
    public function district(): District
    {
        return $this->district;
    }

    /** Return the parent district's stable package ID. */
    public function districtId(): int
    {
        return $this->district->id();
    }

    /** Return the province containing this local level's district. */
    public function province(): Province
    {
        return $this->district->province();
    }

    /** Return the stable package ID of the province reached through the district. */
    public function provinceId(): int
    {
        return $this->district->provinceId();
    }

    /** Return the language-independent classification key from LocalLevelType. */
    public function type(): string
    {
        return $this->type;
    }

    /** Return the classification abbreviation as written in the source language. */
    public function typeLabel(): string
    {
        return $this->typeLabel;
    }

    /**
     * Export the record with scalar parent IDs and both classification forms.
     *
     * @return array{id: int, name: string, language: string, province_id: int, district_id: int, type: string, type_label: string}
     */
    public function toArray(): array
    {
        return parent::toArray() + [
            'province_id' => $this->provinceId(),
            'district_id' => $this->districtId(),
            'type' => $this->type(),
            'type_label' => $this->typeLabel(),
        ];
    }
}
