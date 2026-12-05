<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData;

use InvalidArgumentException;

/**
 * The original v1 views, including their original keys, values, and order.
 *
 * @phpstan-type LocalLevelGroups array<string, list<string>>
 * @phpstan-type Hierarchy array<string, array<string, LocalLevelGroups>>
 */
final class RawData
{
    /** @var array<string, Hierarchy>|null */
    private ?array $hierarchy = null;

    /** @var array<string, list<string>>|null */
    private ?array $provinceLists = null;

    /** @var array<string, list<string>>|null */
    private ?array $districtLists = null;

    /** @var array<string, array<string, list<string>>>|null */
    private ?array $provinceDistrictMaps = null;

    /** @var array<string, array<string, LocalLevelGroups>>|null */
    private ?array $districtLocalLevelMaps = null;

    /**
     * Return the nested province → district → classification → name hierarchy.
     *
     * @return Hierarchy
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function all(string $language = Language::ENGLISH): array
    {
        Language::validate($language);

        if ($this->hierarchy === null) {
            require __DIR__ . '/Datas/allData.php';

            /**
             * @var Hierarchy $allData
             * @var Hierarchy $allDataInDevanagari
             */
            $this->hierarchy = [Language::ENGLISH => $allData, Language::NEPALI => $allDataInDevanagari];
        }

        return $this->hierarchy[$language];
    }

    /**
     * Return the original flat province list, which can differ from the hierarchy.
     *
     * @return list<string>
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function provinces(string $language = Language::ENGLISH): array
    {
        Language::validate($language);

        if ($this->provinceLists === null) {
            require __DIR__ . '/Datas/provinces.php';

            /**
             * @var list<string> $provinces
             * @var list<string> $provincesInDevanagari
             */
            $this->provinceLists = [Language::ENGLISH => $provinces, Language::NEPALI => $provincesInDevanagari];
        }

        return $this->provinceLists[$language];
    }

    /**
     * Return the original flat district list without reconciling names or counts.
     *
     * @return list<string>
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function districts(string $language = Language::ENGLISH): array
    {
        Language::validate($language);

        if ($this->districtLists === null) {
            require __DIR__ . '/Datas/districts.php';

            /**
             * @var list<string> $districts
             * @var list<string> $districtsInDevanagari
             */
            $this->districtLists = [Language::ENGLISH => $districts, Language::NEPALI => $districtsInDevanagari];
        }

        return $this->districtLists[$language];
    }

    /**
     * Return the original province-to-district map, keyed by province name.
     *
     * @return array<string, list<string>>
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function provincesWithDistricts(string $language = Language::ENGLISH): array
    {
        Language::validate($language);

        if ($this->provinceDistrictMaps === null) {
            require __DIR__ . '/Datas/provincesWithDistricts.php';

            /**
             * @var array<string, list<string>> $provincesWithDistricts
             * @var array<string, list<string>> $provincesWithDistrictsInDevanagari
             */
            $this->provinceDistrictMaps = [
                Language::ENGLISH => $provincesWithDistricts,
                Language::NEPALI => $provincesWithDistrictsInDevanagari,
            ];
        }

        return $this->provinceDistrictMaps[$language];
    }

    /**
     * Return names grouped by district and original classification label.
     *
     * @return array<string, LocalLevelGroups>
     * @throws InvalidArgumentException If the language is neither `en` nor `ne`.
     */
    public function districtsWithLocalBodies(string $language = Language::ENGLISH): array
    {
        Language::validate($language);

        if ($this->districtLocalLevelMaps === null) {
            require __DIR__ . '/Datas/districtsWithLocalBodies.php';

            /**
             * @var array<string, LocalLevelGroups> $districtsWithLocalBodies
             * @var array<string, LocalLevelGroups> $districtsWithLocalBodiesInDevanagari
             */
            $this->districtLocalLevelMaps = [
                Language::ENGLISH => $districtsWithLocalBodies,
                Language::NEPALI => $districtsWithLocalBodiesInDevanagari,
            ];
        }

        return $this->districtLocalLevelMaps[$language];
    }
}
