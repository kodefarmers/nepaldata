<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Tests\Unit;

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Internal\Catalog;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\NepalData;
use LogicException;
use PHPUnit\Framework\TestCase;

final class ImmutabilityTest extends TestCase
{
    /** Exercise the constructor on a record already shared by the catalog. */
    public function testCallingARecordConstructorAgainCannotOverwriteSharedData(): void
    {
        $data = new NepalData();
        $district = $data->districts()->findOrFail(District::KASKI);
        $otherCatalog = new Catalog($data->raw(), Language::NEPALI);

        $this->expectException(LogicException::class);

        try {
            $district->__construct(
                $otherCatalog,
                District::HUMLA,
                'Changed',
                $data->provinces()->findOrFail(Province::KARNALI)
            );
        } finally {
            self::assertSame('Kaski', $data->districts()->findOrFail(District::KASKI)->name());
            self::assertSame(Province::GANDAKI, $district->provinceId());
        }
    }

    /** Reinitializing an existing query must leave its cached selection intact. */
    public function testCallingAQueryConstructorAgainCannotEmptyTheSharedQuery(): void
    {
        $data = new NepalData();
        $query = $data->provinces();
        $original = $query->toArray();

        $this->expectException(LogicException::class);

        try {
            $query->__construct([]);
        } finally {
            self::assertSame($original, $data->provinces()->toArray());
        }
    }

    /** A property assignment must not shadow a source name on a record. */
    public function testRecordsRejectPropertyWrites(): void
    {
        $province = (new NepalData())->provinces()->findOrFail(Province::KOSHI);
        $this->expectException(LogicException::class);

        $province->name = 'Changed';
    }

    /** A property assignment must not shadow the query's selection. */
    public function testQueriesRejectPropertyWrites(): void
    {
        $query = (new NepalData())->provinces();
        $this->expectException(LogicException::class);

        $query->records = [];
    }

    /** Both raw nested arrays and typed row exports can be edited independently. */
    public function testChangingReturnedArraysDoesNotChangeCachedData(): void
    {
        $data = new NepalData();
        $hierarchy = $data->raw()->all();
        $rows = $data->districts()->whereId(District::TAPLEJUNG)->toArray();

        $hierarchy['Koshi']['Taplejung']['Na.Pa.'][0] = 'Changed';
        $rows[0]['name'] = 'Changed';

        self::assertSame('Taplejung(Phungling)', $data->raw()->all()['Koshi']['Taplejung']['Na.Pa.'][0]);
        self::assertSame('Taplejung', $data->districts()->findOrFail(District::TAPLEJUNG)->name());
    }
}
