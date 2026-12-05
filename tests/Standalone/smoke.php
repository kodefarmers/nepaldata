<?php

declare(strict_types=1);

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\NepalData;

require $argv[1];

if (class_exists(Illuminate\Support\ServiceProvider::class) || class_exists(PHPUnit\Framework\TestCase::class)) {
    throw new RuntimeException('Use the autoloader of a standalone consumer without development dependencies.');
}

$data = new NepalData();
$province = $data->provinces(Language::NEPALI)->findOrFail(Province::KOSHI);
$levels = $data->localLevels()->whereDistrict(District::TAPLEJUNG)->municipalities();

if ($province->name() !== 'कोशी' || $province->districts()->count() !== 14 || $levels->count() !== 1) {
    throw new RuntimeException('Standalone data retrieval failed.');
}

$rows = json_decode(json_encode($levels, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);

if ($rows[0]['name'] !== 'Taplejung(Phungling)' || $data->raw()->provinces()[1] !== 'Madesh') {
    throw new RuntimeException('Standalone serialization or raw data access failed.');
}

echo 'Standalone smoke test passed.' . PHP_EOL;
