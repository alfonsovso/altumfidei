<?php

namespace App\Support;

final class Roles
{
    public const SUPER_ADMIN = 'super-admin';

    public const ADMIN = 'admin';

    public const USER = 'user';

    public const CUSTOMER = 'customer';

    /**
     * Roles that sign in through the Filament panel.
     *
     * @return array<int, string>
     */
    public static function panel(): array
    {
        return [self::SUPER_ADMIN, self::ADMIN, self::USER];
    }

    /**
     * @return array<int, string>
     */
    public static function all(): array
    {
        return [...self::panel(), self::CUSTOMER];
    }
}
