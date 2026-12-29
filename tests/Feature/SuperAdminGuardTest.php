<?php

use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CatalogueComponent;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CatalogueUser;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\GuardedPage;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\GuardedResource;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

/**
 * super_admin only counts on the guard the user's permissions are checked
 * under ('web' for CatalogueUser), the same rule as Shield's own Gate check
 * since filament-shield 4.4.
 */
function actingAsSuperAdminOf(string $guard): void
{
    $role = Role::create(['name' => 'super_admin', 'guard_name' => $guard]);

    $user = new CatalogueUser;
    $user->id = 1;
    $user->exists = true;

    // Written directly: Spatie refuses to assign a role of a foreign guard.
    DB::table('model_has_roles')->insert([
        'role_id' => $role->id,
        'model_type' => $user->getMorphClass(),
        'model_id' => $user->id,
    ]);

    test()->actingAs($user);
}

dataset('checks', [
    'page access' => [fn (): bool => GuardedPage::canAccess()],
    'page action' => [fn (): bool => (new GuardedPage)->canShield('editSettings')],
    'resource action' => [fn (): bool => GuardedResource::canShield('export')],
    'component action' => [fn (): bool => (new CatalogueComponent)->canShield('delete')],
]);

// The Gate has its own super admin check; without this it would answer for the trait.
beforeEach(fn () => Illuminate\Support\Facades\Gate::swap(
    new Illuminate\Auth\Access\Gate(app(), fn () => auth()->user())
));

it('lets a super admin of the own guard pass', function (Closure $check) {
    actingAsSuperAdminOf('web');

    expect($check())->toBeTrue();
})->with('checks');

it('does not let a super admin of another guard pass', function (Closure $check) {
    actingAsSuperAdminOf('admin');

    expect($check())->toBeFalse();
})->with('checks');
