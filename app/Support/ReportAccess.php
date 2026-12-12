<?php

// app/Support/ReportAccess.php

namespace App\Support;

use App\Models\User;

class ReportAccess
{
    /** These roles always see every report (your protected system roles). */
    private const FULL_ACCESS = ['super_admin', 'operations_manager'];

    public static function allows(User $user, string $report): bool
    {
        // can() returns false, without an error, if the permission does not exist
        return self::isAdmin($user) || $user->can("reports.$report");
    }

    public static function isAdmin(User $user): bool
    {
        return $user->hasAnyRole(self::FULL_ACCESS);
    }
}