<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Queries;

use InvalidArgumentException;
use KodeFarmers\NepalData\Entities\LocalLevel;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\LocalLevelType;

/**
 * Select local levels by their parent districts, provinces, or classification.
 *
 * @extends Query<LocalLevel>
 */
final class LocalLevelQuery extends Query
{
    /**
     * Keep local levels belonging to any supplied province ID.
     *
     * @throws InvalidArgumentException If any province ID is less than one.
     */
    public function whereProvince(int $provinceId, int ...$moreProvinceIds): self
    {
        $ids = self::idSet($provinceId, $moreProvinceIds);

        return $this->filter(static fn (LocalLevel $level): bool => isset($ids[$level->provinceId()]));
    }

    /**
     * Keep local levels belonging to any supplied district ID.
     *
     * @throws InvalidArgumentException If any district ID is less than one.
     */
    public function whereDistrict(int $districtId, int ...$moreDistrictIds): self
    {
        $ids = self::idSet($districtId, $moreDistrictIds);

        return $this->filter(static fn (LocalLevel $level): bool => isset($ids[$level->districtId()]));
    }

    /**
     * Keep local levels matching any supplied LocalLevelType key.
     *
     * @throws InvalidArgumentException If any classification key is unknown.
     */
    public function whereType(string $type, string ...$moreTypes): self
    {
        $labels = LocalLevelType::labels(Language::ENGLISH);
        $types = array_fill_keys(array_merge([$type], $moreTypes), true);

        foreach (array_keys($types) as $name) {
            if (!isset($labels[$name])) {
                throw new InvalidArgumentException('Unknown local level type: ' . $name);
            }
        }

        return $this->filter(static fn (LocalLevel $level): bool => isset($types[$level->type()]));
    }

    /** Keep municipalities, metropolitan cities, and sub-metropolitan cities. */
    public function municipalities(): self
    {
        return $this->whereType(
            LocalLevelType::METROPOLITAN_CITY,
            LocalLevelType::SUB_METROPOLITAN_CITY,
            LocalLevelType::MUNICIPALITY
        );
    }

    /** Keep only rural municipalities. */
    public function ruralMunicipalities(): self
    {
        return $this->whereType(LocalLevelType::RURAL_MUNICIPALITY);
    }
}
