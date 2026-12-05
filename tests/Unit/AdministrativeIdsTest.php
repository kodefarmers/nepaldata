<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Tests\Unit;

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\NepalData;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class AdministrativeIdsTest extends TestCase
{
    /** Verify both catalogs cover all named IDs and give each district the same parent ID. */
    public function testEveryNamedIdIsUniqueAndResolvesInBothLanguages(): void
    {
        $data = new NepalData();

        foreach ([Language::ENGLISH, Language::NEPALI] as $language) {
            $provinceIds = array_values((new ReflectionClass(Province::class))->getConstants());
            $districtIds = array_values((new ReflectionClass(District::class))->getConstants());

            self::assertCount(7, array_unique($provinceIds));
            self::assertCount(77, array_unique($districtIds));
            self::assertEqualsCanonicalizing($provinceIds, $data->provinces($language)->ids());
            self::assertEqualsCanonicalizing($districtIds, $data->districts($language)->ids());
        }

        $nepali = $data->districts(Language::NEPALI);

        foreach ($data->districts()->all() as $district) {
            self::assertSame($district->provinceId(), $nepali->findOrFail($district->id())->provinceId());
        }
    }

    /** Check that a constant can identify a place even when its source spelling differs. */
    public function testNamedIdsFindTheSamePlacesWithoutChangingSourceSpellings(): void
    {
        $data = new NepalData();
        $kaski = $data->districts()->whereProvince(Province::GANDAKI)->findOrFail(District::KASKI);
        $nepaliKaski = $data->districts(Language::NEPALI)->whereProvince(Province::GANDAKI)->findOrFail(District::KASKI);

        self::assertSame('Kaski', $kaski->name());
        self::assertSame('कास्की', $nepaliKaski->name());
        self::assertSame('कर्णाली', $data->provinces(Language::NEPALI)->findOrFail(Province::KARNALI)->name());
        self::assertSame('Madhesh', $data->provinces()->findOrFail(Province::MADHESH)->name());
        self::assertSame('Kavrepalanchok', $data->districts()->findOrFail(District::KAVREPALANCHOWK)->name());
        self::assertSame('Terhathum', $data->districts()->findOrFail(District::TEHRATHUM)->name());
    }
}
