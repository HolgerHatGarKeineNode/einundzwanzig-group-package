<?php

declare(strict_types=1);

namespace Einundzwanzig\Group\Portal;

/**
 * The web default of {@see DisplayTimezone}: one zone for every visitor, from
 * `group.display_timezone`. An unknown identifier falls back to `Europe/Berlin` rather
 * than throwing on a public page.
 */
final class ConfiguredDisplayTimezone implements DisplayTimezone
{
    public const FALLBACK = 'Europe/Berlin';

    public function name(): string
    {
        $configured = config('group.display_timezone');

        return is_string($configured) && in_array($configured, timezone_identifiers_list(), true)
            ? $configured
            : self::FALLBACK;
    }
}
