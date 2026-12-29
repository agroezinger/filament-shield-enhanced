<?php

use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CataloguePage;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CatalogueResource;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CatalogueUser;
use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\CreateRole;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\EditRole;
use Filament\Facades\Filament;
use Filament\Panel;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * filament-shield 4.4 filters the submitted permissions against its own
 * catalogue when a role is saved. The save hooks of Shield's real role pages
 * are called here, so a change in how Shield filters shows up as a failure.
 */
const FINE_GRAINED_KEYS = [
    'Page:EditSettings:CataloguePage',
    'Export:CatalogueUser',
    'Component:Delete:CatalogueComponent',
];

beforeEach(function () {
    if (! method_exists(\BezhanSalleh\FilamentShield\FilamentShield::class, 'getEntitiesPermissionsFor')) {
        $this->markTestSkipped('Requires filament-shield 4.4 or later.');
    }

    config([
        'auth.providers.users.model' => CatalogueUser::class,
        'filament-shield-enhanced.components.scan_paths' => [
            dirname(__DIR__).'/Fixtures' => 'Agroezinger\\FilamentShieldEnhanced\\Tests\\Fixtures',
        ],
    ]);

    $panel = Panel::make()
        ->id('catalogue')
        ->default()
        ->authGuard('web')
        ->pages([CataloguePage::class])
        ->resources([CatalogueResource::class])
        ->plugin(FilamentShieldPlugin::make());

    Filament::registerPanel($panel);
    Filament::setCurrentPanel($panel);
});

/** Runs a role page's own save hooks without rendering the form. */
function saveRoleThroughShield(string $pageClass, string $mutate, string $after, Role $role, array $permissions): void
{
    $page = new $pageClass;
    $page->record = $role;
    $page->data = ['name' => $role->name, 'guard_name' => 'web', 'custom_field' => $permissions];

    (new ReflectionMethod($page, $mutate))->invoke($page, $page->data);
    (new ReflectionMethod($page, $after))->invoke($page);
}

it('lists fine-grained permissions as grantable next to the standard ones', function () {
    expect(FilamentShield::getEntitiesPermissionsFor('web'))
        ->toContain(...FINE_GRAINED_KEYS)
        ->toContain('Page:View:CataloguePage', 'ViewAny:CatalogueUser')
        ->and(FilamentShield::getEntitiesPermissionsFor('web'))->toHaveCount(
            count(array_unique(FilamentShield::getEntitiesPermissionsFor('web')))
        );
});

it('does not list page and resource permissions for a guard the panel does not manage', function () {
    expect(FilamentShield::getEntitiesPermissionsFor('other'))
        ->not->toContain('Page:EditSettings:CataloguePage')
        ->not->toContain('Export:CatalogueUser');
});

it('keeps fine-grained permissions when a role is created', function () {
    $role = Role::create(['name' => 'editor', 'guard_name' => 'web']);

    saveRoleThroughShield(CreateRole::class, 'mutateFormDataBeforeCreate', 'afterCreate', $role, FINE_GRAINED_KEYS);

    expect($role->fresh()->permissions->pluck('name')->all())->toEqualCanonicalizing(FINE_GRAINED_KEYS);
});

it('revokes a fine-grained permission that was unchecked', function () {
    $role = Role::create(['name' => 'editor', 'guard_name' => 'web']);
    foreach (FINE_GRAINED_KEYS as $key) {
        $role->givePermissionTo(Permission::create(['name' => $key, 'guard_name' => 'web']));
    }

    saveRoleThroughShield(EditRole::class, 'mutateFormDataBeforeSave', 'afterSave', $role, ['Export:CatalogueUser']);

    expect($role->fresh()->permissions->pluck('name')->all())->toBe(['Export:CatalogueUser']);
});

it('still rejects permissions that no entity declares', function () {
    $role = Role::create(['name' => 'editor', 'guard_name' => 'web']);

    saveRoleThroughShield(CreateRole::class, 'mutateFormDataBeforeCreate', 'afterCreate', $role, ['Page:Invented:CataloguePage']);

    expect($role->fresh()->permissions)->toBeEmpty();
});
