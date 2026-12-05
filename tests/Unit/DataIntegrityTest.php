<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Tests\Unit;

use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\NepalData;
use PHPUnit\Framework\TestCase;

final class DataIntegrityTest extends TestCase
{
    /** Compare all ten raw views with fingerprints captured before the rewrite. */
    public function testEveryOriginalViewPreservesKeysValuesAndOrderInBothLanguages(): void
    {
        $fingerprints = [
            'all' => [
                Language::ENGLISH => '55370b74c39b71b4d1976383ea94581944e08d7544a34f195bebb108d7b8082b',
                Language::NEPALI => '44e734e63c1c5de72f4d445d0d326a2bc001d0c8d33664850fe33468529fd028',
            ],
            'provinces' => [
                Language::ENGLISH => '9caf435ea358197c444061031593714ff400e871530e30454a2e5e869aba2e4b',
                Language::NEPALI => 'ccb883a59dd7e92c88e21a372527803a7c0a421a47b332ffbf6d08d4c4b70772',
            ],
            'districts' => [
                Language::ENGLISH => 'bc8828448367fba02e4a8cff40a8734d85a5394cbe720cf7d75e4b5226426fa9',
                Language::NEPALI => 'ecccbe79b5b06be4e292548959a60f81552d4d47392e7d79e8b098e9f19b8664',
            ],
            'provincesWithDistricts' => [
                Language::ENGLISH => '0d449300d60c22925a5f821cdb64ff40bbf24e725a44efaf7d4904dcaddfce1c',
                Language::NEPALI => 'f18ce72de8fbc3d7e9fba4db477e57bc272f9714bfce14dc66c92b9e8cf7a6a3',
            ],
            'districtsWithLocalBodies' => [
                Language::ENGLISH => '01398c81a536e4e62c99e3ff898f27824c4d5aaccd03f9893ce4f768ee161710',
                Language::NEPALI => 'd19266f66666ef56b052149706d192e462bb62028f1264b9b15dfe09d481dc44',
            ],
        ];
        $raw = (new NepalData())->raw();

        foreach ($fingerprints as $method => $fingerprintsByLanguage) {
            foreach ($fingerprintsByLanguage as $language => $fingerprint) {
                self::assertSame($fingerprint, hash('sha256', serialize($raw->$method($language))), "$method ($language)");
            }
        }
    }

    /** Rebuild the source hierarchy from the typed records, including empty classifications. */
    public function testTypedRelationshipsReconstructTheCompleteOriginalHierarchy(): void
    {
        $data = new NepalData();

        foreach ([Language::ENGLISH, Language::NEPALI] as $language) {
            $hierarchy = $data->raw()->all($language);
            $actual = [];

            foreach ($data->provinces($language)->all() as $province) {
                foreach ($province->districts()->all() as $district) {
                    $groups = $hierarchy[$province->name()][$district->name()];
                    $actualGroups = array_fill_keys(array_keys($groups), []);

                    foreach ($district->localLevels()->all() as $level) {
                        $actualGroups[$level->typeLabel()][] = $level->name();
                    }

                    $actual[$province->name()][$district->name()] = $actualGroups;
                }
            }

            self::assertSame($hierarchy, $actual, $language);
        }
    }
}
