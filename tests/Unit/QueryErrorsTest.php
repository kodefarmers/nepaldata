<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Tests\Unit;

use DomainException;
use InvalidArgumentException;
use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\LocalLevelType;
use KodeFarmers\NepalData\NepalData;
use OutOfBoundsException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class QueryErrorsTest extends TestCase
{
    /** Treat valid but unknown IDs as misses for both lookup and collection operations. */
    public function testMissingRecordsAndUnknownPositiveFiltersYieldEmptyResults(): void
    {
        $data = new NepalData();
        $filtered = $data->districts()->whereProvince(PHP_INT_MAX);

        self::assertNull($data->provinces()->find(PHP_INT_MAX));
        self::assertNull($data->districts()->findByName('Unknown district'));
        self::assertSame([], $data->localLevels()->whereProvince(PHP_INT_MAX)->all());
        self::assertSame([], $data->localLevels()->whereDistrict(PHP_INT_MAX)->all());
        self::assertNull($filtered->first());
        self::assertNull($filtered->find(District::TAPLEJUNG));
        self::assertSame([], $filtered->ids());
        self::assertSame([], $filtered->names());
        self::assertSame([], $filtered->get());
    }

    /** A record that exists outside the current filter is still a failed lookup. */
    public function testFindOrFailUsesCurrentFilters(): void
    {
        $this->expectException(OutOfBoundsException::class);

        (new NepalData())->districts()->whereProvince(Province::MADHESH)->findOrFail(District::TAPLEJUNG);
    }

    /** Require the caller to narrow a name lookup that matches several local levels. */
    public function testAmbiguousNamesDoNotReturnAnArbitraryRecord(): void
    {
        $this->expectException(DomainException::class);

        (new NepalData())->localLevels()->findByName('Madi');
    }

    /** Distinguish an invalid lookup ID from a valid but unknown ID. */
    public function testNonPositiveLookupIdsAreInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->provinces()->find(0);
    }

    /** Validate subsequent district IDs even when the first one is valid. */
    public function testNonPositiveFilterIdsAreInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->localLevels()->whereDistrict(District::KASKI, -1);
    }

    /** Reject an invalid additional ID in a multi-record selection. */
    public function testIdSelectionRejectsInvalidAdditionalIds(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->provinces()->whereId(Province::KARNALI, 0);
    }

    /** Do not accept source abbreviations as normalized classification keys. */
    public function testUnknownLocalLevelTypesAreInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->localLevels()->whereType(LocalLevelType::MUNICIPALITY, 'Na.Pa.');
    }

    /** Reject unsupported language aliases rather than silently changing language. */
    public function testUnsupportedLanguagesAreInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->districts('english');
    }

    /** Apply the same language-code rules to the legacy views. */
    public function testRawViewsAlsoRejectUnsupportedLanguages(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->raw()->provinces('np');
    }

    /** Treat Unicode spaces as blank along with standard ASCII whitespace. */
    public function testBlankSearchTermsAreInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->provinces()->search(" \t\u{00A0}\u{2003}");
    }

    /** Report invalid UTF-8 rather than treating it as an ordinary missing name. */
    public function testMalformedUtf8NamesAreInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new NepalData())->provinces()->whereName("\xff");
    }

    /** Propagate a callback failure even if the query has already visited other records. */
    public function testCustomPredicateExceptionsReachTheCallerWithoutChangingTheQuery(): void
    {
        $query = (new NepalData())->provinces();
        $ids = $query->ids();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Filter failed');

        try {
            $query->filter(static function (Province $province): bool {
                if ($province->id() === Province::KARNALI) {
                    throw new RuntimeException('Filter failed');
                }

                return false;
            });
        } finally {
            self::assertSame($ids, $query->ids());
        }
    }
}
