<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Tests\Unit;

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\LocalLevel;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\LocalLevelType;
use KodeFarmers\NepalData\NepalData;
use PHPUnit\Framework\TestCase;

final class NepalDataTest extends TestCase
{
    private NepalData $data;

    /** Give each test a fresh core instance and catalog cache. */
    protected function setUp(): void
    {
        $this->data = new NepalData();
    }

    /** Check the expected counts, language codes, and numeric ID order of each view. */
    public function testEachSnapshotPreservesTheOriginalIdsAndSourceOrder(): void
    {
        foreach ([Language::ENGLISH, Language::NEPALI] as $language) {
            $queries = [
                7 => $this->data->provinces($language),
                77 => $this->data->districts($language),
                721 => $this->data->localLevels($language),
            ];

            foreach ($queries as $count => $query) {
                self::assertCount($count, $query);
                self::assertSame(range(1, $count), $query->ids());
                self::assertSame(array_fill(0, $count, $language), array_column($query->toArray(), 'language'));
                self::assertSame($query->first(), $query->find($query->ids()[0]));
                self::assertSame($count, $query->findOrFail($count)->id());
            }
        }
    }

    /** Traversal and equivalent ID filters must select the same localized records. */
    public function testRelationshipsAndFiltersStayInTheirOwnLanguage(): void
    {
        foreach ([Language::ENGLISH => 'Koshi', Language::NEPALI => 'कोशी'] as $language => $name) {
            $province = $this->data->provinces($language)->findOrFail(Province::KOSHI);
            $district = $this->data->districts($language)->findOrFail(District::TAPLEJUNG);
            $level = $this->data->localLevels($language)->whereDistrict(District::TAPLEJUNG)->first();

            self::assertSame($name, $province->name());
            self::assertSame($province, $district->province());
            self::assertSame($district, $level->district());
            self::assertSame($province, $level->province());
            self::assertSame($level->id(), $district->localLevels()->ids()[0]);
            self::assertCount(14, $province->districts());
            self::assertCount(133, $province->localLevels());
            self::assertCount(9, $district->localLevels());
            self::assertSame($province->districts()->ids(), $this->data->districts($language)->whereProvince(Province::KOSHI)->ids());
            self::assertSame($province->localLevels()->ids(), $this->data->localLevels($language)->whereProvince(Province::KOSHI)->ids());
            self::assertSame($district->localLevels()->ids(), $this->data->localLevels($language)->whereDistrict(District::TAPLEJUNG)->ids());
        }
    }

    /** Compare each type and the urban and rural groups with their snapshot totals. */
    public function testEveryAdministrativeTypeIsFilterableInBothLanguages(): void
    {
        $counts = [
            LocalLevelType::METROPOLITAN_CITY => 6,
            LocalLevelType::SUB_METROPOLITAN_CITY => 9,
            LocalLevelType::MUNICIPALITY => 259,
            LocalLevelType::RURAL_MUNICIPALITY => 447,
        ];

        foreach ([Language::ENGLISH, Language::NEPALI] as $language) {
            $levels = $this->data->localLevels($language);

            foreach ($counts as $type => $count) {
                $selected = $levels->whereType($type);

                self::assertCount($count, $selected);
                self::assertSame([$type], array_values(array_unique(array_column($selected->toArray(), 'type'))));
            }

            self::assertCount(274, $levels->municipalities());
            self::assertCount(447, $levels->ruralMunicipalities());
            self::assertCount(0, $levels->municipalities()->ruralMunicipalities());
        }
    }

    /** Check ASCII case folding while keeping English and Nepali searches separate. */
    public function testSearchingUsesAsWrittenNamesAndTheSelectedLanguage(): void
    {
        $english = $this->data->localLevels();
        $nepali = $this->data->localLevels(Language::NEPALI);

        self::assertSame('Taplejung(Phungling)', $english->search('PHUNGLING')->first()->name());
        self::assertSame('फुङलिङ', $nepali->search('फुङ')->first()->name());
        self::assertSame([], $english->search('फुङ')->all());
        self::assertSame([], $nepali->search('phungling')->all());
        self::assertSame('Koshi', $this->data->provinces()->findByName('KOSHI')->name());
        self::assertNull($this->data->provinces()->findByName('Kosh'));
        self::assertSame('काठमाडौँ', $this->data->districts(Language::NEPALI)->findByName('काठमाडौँ')->name());
        self::assertCount(4, $english->whereName('MADI'));
    }

    /** Preserve the original selection and ID lookups when a derived query is sorted. */
    public function testQueriesCanBeChainedSortedAndReusedWithoutLeakingFilters(): void
    {
        $base = $this->data->localLevels();
        $district = $base->whereProvince(Province::KOSHI)->whereDistrict(District::TAPLEJUNG);
        $rural = $district->ruralMunicipalities();
        $sorted = $rural->orderByName();

        self::assertCount(721, $base);
        self::assertCount(9, $district);
        self::assertCount(8, $rural);
        self::assertSame('Sirijangha', $rural->first()->name());
        self::assertSame('AathraiTriveni', $sorted->first()->name());
        self::assertSame($rural->first(), $sorted->find($rural->first()->id()));
        self::assertNull($rural->find($district->municipalities()->first()->id()));
        self::assertSame($base->toArray(), $this->data->localLevels()->toArray());

        $matches = $base->whereName('Madi');
        self::assertSame($matches->ids(), $matches->orderByName()->ids());
    }

    /** Select IDs without repeating records or moving them into argument order. */
    public function testMultipleIdsAreSelectedInQueryOrderWithoutDuplicates(): void
    {
        $provinces = $this->data->provinces();
        $selected = $provinces->whereId(Province::KARNALI, Province::KOSHI, Province::KARNALI, PHP_INT_MAX);

        self::assertSame([Province::KOSHI, Province::KARNALI], $selected->ids());
        self::assertSame(['Koshi', 'Karnali'], $selected->names());
        self::assertSame([Province::KARNALI, Province::KOSHI], $selected->orderByName()->ids());
        self::assertSame([], $selected->whereId(Province::GANDAKI)->names());
        self::assertCount(7, $provinces);
    }

    /** Combine alternative values within a filter and require every chained filter to match. */
    public function testMultiValueFiltersMatchAnyValueWithinEachFilterAndComposeAcrossFilters(): void
    {
        $districts = $this->data->districts()
            ->whereProvince(Province::KARNALI, Province::GANDAKI, Province::KARNALI);
        self::assertCount(21, $districts);
        self::assertSame(
            ['Kaski', 'Humla'],
            $districts->whereId(District::HUMLA, District::KASKI, District::KATHMANDU)->names()
        );

        $levels = $this->data->localLevels();
        $selected = $levels->whereProvince(Province::KARNALI, Province::GANDAKI)
            ->whereDistrict(District::KATHMANDU, District::HUMLA, District::KASKI);

        self::assertSame([District::KASKI, District::HUMLA], array_values(array_unique(array_column($selected->toArray(), 'district_id'))));
        self::assertSame(['Pokhara'], $selected->whereType(
            LocalLevelType::METROPOLITAN_CITY,
            LocalLevelType::SUB_METROPOLITAN_CITY
        )->names());
        self::assertCount(15, $levels->whereType(LocalLevelType::METROPOLITAN_CITY, LocalLevelType::SUB_METROPOLITAN_CITY));
    }

    /** Apply a typed callback only to records in the already narrowed selection. */
    public function testCustomPredicatesComposeWithBuiltInFilters(): void
    {
        $base = $this->data->localLevels()->whereDistrict(District::KASKI, District::MYAGDI);
        $selected = $base->filter(static function (LocalLevel $level): bool {
            return $level->name() === 'Annapurna' || $level->type() === LocalLevelType::METROPOLITAN_CITY;
        })->orderByName();

        self::assertSame(['Annapurna', 'Annapurna', 'Pokhara'], $selected->names());
        self::assertCount(11, $base);
    }

    /** Resolve an otherwise ambiguous local level name within one district. */
    public function testAnExactNameCanBeDisambiguatedByDistrict(): void
    {
        $chitwan = $this->data->districts()->findOrFail(District::CHITWAN);
        $madi = $this->data->localLevels()->whereDistrict(District::CHITWAN)->findByName('madi');

        self::assertSame('Madi', $madi->name());
        self::assertSame($chitwan, $madi->district());
    }

    /** Compare array and JSON exports, including parent IDs, Nepali text, and empty selections. */
    public function testEntitiesAndFilteredQueriesSerializeToScalarRecords(): void
    {
        $filtered = $this->data->localLevels(Language::NEPALI)->whereDistrict(District::TAPLEJUNG)->municipalities();
        $level = $filtered->first();
        $expected = [
            'id' => 1,
            'name' => 'फुङलिङ',
            'language' => 'ne',
            'province_id' => Province::KOSHI,
            'district_id' => District::TAPLEJUNG,
            'type' => 'municipality',
            'type_label' => 'न.पा.',
        ];

        self::assertSame(['id' => Province::KOSHI, 'name' => 'कोशी', 'language' => 'ne'], $level->province()->toArray());
        self::assertSame([
            'id' => District::TAPLEJUNG,
            'name' => 'ताप्लेजुङ',
            'language' => 'ne',
            'province_id' => Province::KOSHI,
        ], $level->district()->toArray());
        self::assertSame($expected, $level->toArray());
        self::assertSame($expected, json_decode(json_encode($level, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR));

        self::assertSame([$expected], $filtered->toArray());
        self::assertSame([$expected], json_decode(json_encode($filtered, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR));
        self::assertSame('[]', json_encode($filtered->ruralMunicipalities(), JSON_THROW_ON_ERROR));
    }
}
