<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Tests\Laravel;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\PackageManifest;
use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;
use KodeFarmers\NepalData\Facades\NepalData as Facade;
use KodeFarmers\NepalData\Language;
use KodeFarmers\NepalData\NepalData;
use KodeFarmers\NepalData\NepalDataServiceProvider;
use Orchestra\Testbench\TestCase;

final class LaravelIntegrationTest extends TestCase
{
    /**
     * Register the provider explicitly for the Testbench application.
     *
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [NepalDataServiceProvider::class];
    }

    /** Container injection and facade calls must share the same core instance and data. */
    public function testTheCoreIsAvailableThroughDependencyInjectionAndTheFacade(): void
    {
        $data = $this->app->call(static fn (NepalData $data): NepalData => $data);

        self::assertSame($this->app->make(NepalData::class), $data);
        self::assertSame($data, Facade::getFacadeRoot());
        self::assertSame($data->raw(), Facade::raw());
        self::assertSame('कोशी', Facade::provinces(Language::NEPALI)->findOrFail(Province::KOSHI)->name());
        self::assertSame($data->districts(), Facade::districts());
        self::assertCount(7, Facade::localLevels()->whereDistrict(District::TAPLEJUNG)->ruralMunicipalities()->search('a'));
        self::assertCount(721, Facade::localLevels());
        self::assertSame(['Kaski', 'Humla'], collect(Facade::districts()
            ->whereProvince(Province::GANDAKI, Province::KARNALI)
            ->whereId(District::KASKI, District::HUMLA)
            ->toArray())->pluck('name')->all());
    }

    /** Exercise Laravel's real package manifest using the repository's Composer metadata. */
    public function testLaravelDiscoversTheProviderFromComposerPackageMetadata(): void
    {
        $files = new Filesystem();
        $directory = sys_get_temp_dir() . '/nepaldata-discovery-' . bin2hex(random_bytes(8));
        $files->makeDirectory($directory . '/vendor/composer', 0700, true);

        try {
            $package = json_decode($files->get(dirname(__DIR__, 2) . '/composer.json'), true, 512, JSON_THROW_ON_ERROR);
            $files->put(
                $directory . '/vendor/composer/installed.json',
                json_encode(['packages' => [$package]], JSON_THROW_ON_ERROR)
            );
            $manifest = new PackageManifest($files, $directory, $directory . '/packages.php');

            self::assertSame([NepalDataServiceProvider::class], $manifest->providers());
        } finally {
            $files->deleteDirectory($directory);
        }
    }
}
