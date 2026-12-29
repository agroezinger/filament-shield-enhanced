<?php

namespace Agroezinger\FilamentShieldEnhanced\Support;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Guard;

/**
 * The super-admin bypass shared by HasPageShield, HasResourceShield and
 * HasComponentShield.
 *
 * The role must belong to the guard Spatie checks this user's permissions
 * under, the same rule as filament-shield's own Gate check since 4.4. A
 * super_admin role of another guard does not count.
 *
 * @internal
 */
class SuperAdmin
{
    public static function check(object $user): bool
    {
        return method_exists($user, 'hasRole')
            && $user->hasRole(
                config('filament-shield.super_admin.name', 'super_admin'),
                Guard::getDefaultName($user instanceof Model ? $user : $user::class),
            );
    }
}
