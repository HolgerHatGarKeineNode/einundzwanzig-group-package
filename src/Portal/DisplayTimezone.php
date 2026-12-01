<?php

declare(strict_types=1);

namespace Einundzwanzig\Group\Portal;

/**
 * The clock the read-only Portal pages show their dates on.
 *
 * The Portal API delivers every date in UTC — `/api/meetups` with a `Z`, the lean
 * `/api/mobile/meetups` as a bare `Y-m-d H:i` that is UTC all the same (measured
 * 2026-12-01: Darmstadt `2026-12-01T17:30:00.000000Z` in one, `2026-12-01 17:30` in the
 * other, for a meetup that starts at 18:30 local). Formatting those instants as they come
 * showed every date one hour early in winter and two in summer (twenty-one-companion
 * issue #4).
 *
 * Both catalogs therefore hand out their dates ALREADY in this zone, so a page can call
 * `translatedFormat()` and `toDateString()` without knowing about zones at all. Comparing
 * and sorting are unaffected: they work on the instant.
 *
 * The web host answers from config (`group.display_timezone`); the app binds its own
 * implementation over the user's setting.
 */
interface DisplayTimezone
{
    /** A valid PHP timezone identifier, e.g. `Europe/Berlin`. */
    public function name(): string;
}
