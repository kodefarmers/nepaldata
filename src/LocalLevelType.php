<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData;

/** Stable classification keys shared by the English and Nepali catalogs. */
final class LocalLevelType
{
    public const METROPOLITAN_CITY = 'metropolitan_city';
    public const SUB_METROPOLITAN_CITY = 'sub_metropolitan_city';
    public const MUNICIPALITY = 'municipality';
    public const RURAL_MUNICIPALITY = 'rural_municipality';

    /**
     * Map each classification key to the exact label in the selected source.
     *
     * @internal
     * @return array<string, string>
     */
    public static function labels(string $language): array
    {
        if ($language === Language::NEPALI) {
            return [
                self::METROPOLITAN_CITY => 'म.न.पा.',
                self::SUB_METROPOLITAN_CITY => 'उप-म.',
                self::MUNICIPALITY => 'न.पा.',
                self::RURAL_MUNICIPALITY => 'गा.पा.',
            ];
        }

        return [
            self::METROPOLITAN_CITY => 'Ma.Na.Pa.',
            self::SUB_METROPOLITAN_CITY => 'Upa.Ma.',
            self::MUNICIPALITY => 'Na.Pa.',
            self::RURAL_MUNICIPALITY => 'Ga.Pa.',
        ];
    }

    /** Prevent instantiation of the classification constants. */
    private function __construct()
    {
    }
}
