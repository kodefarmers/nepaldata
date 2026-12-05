<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData;

use InvalidArgumentException;

/** Language codes used by both the typed and original views. */
final class Language
{
    public const ENGLISH = 'en';
    public const NEPALI = 'ne';

    /**
     * Validate the language before loading or indexing a view.
     *
     * @internal
     * @throws InvalidArgumentException If the code is unsupported.
     */
    public static function validate(string $language): void
    {
        if ($language !== self::ENGLISH && $language !== self::NEPALI) {
            throw new InvalidArgumentException('Language must be "en" or "ne".');
        }
    }

    /** Prevent instantiation of the language constants. */
    private function __construct()
    {
    }
}
