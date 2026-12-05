<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Queries;

use InvalidArgumentException;
use KodeFarmers\NepalData\Entities\District;

/**
 * Select districts and narrow them by parent province.
 *
 * @extends Query<District>
 */
final class DistrictQuery extends Query
{
    /**
     * Keep districts belonging to any supplied province ID.
     *
     * @throws InvalidArgumentException If any province ID is less than one.
     */
    public function whereProvince(int $provinceId, int ...$moreProvinceIds): self
    {
        $ids = self::idSet($provinceId, $moreProvinceIds);

        return $this->filter(static fn (District $district): bool => isset($ids[$district->provinceId()]));
    }
}
