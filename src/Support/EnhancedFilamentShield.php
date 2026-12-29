<?php

namespace Agroezinger\FilamentShieldEnhanced\Support;

use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedComponentPermissionsForm;
use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedPagePermissionsForm;
use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedResourcePermissionsForm;
use BezhanSalleh\FilamentShield\FilamentShield;

/**
 * Makes the fine-grained permissions part of the catalogue filament-shield
 * 4.4+ consults when a role is saved.
 *
 * Since 4.4 the role pages only keep submitted permissions that
 * getEntitiesPermissionsFor() lists for the role's guard. Shield doesn't know
 * the actions declared via getShieldPagePermissions(),
 * getShieldResourcePermissions() and getShieldComponentPermissions(), so
 * without this they would be dropped silently on save, and could not be
 * revoked either.
 *
 * filament-shield < 4.4 never calls this method.
 *
 * @internal
 */
class EnhancedFilamentShield extends FilamentShield
{
    /**
     * @return array<int, string>
     */
    public function getEntitiesPermissionsFor(string $guard): array
    {
        // Not available before filament-shield 4.4.
        if (! method_exists(FilamentShield::class, 'getEntitiesPermissionsFor')) {
            return [];
        }

        $entities = [
            ...$this->entitiesForGuard($this->getPages(), $guard),
            ...$this->entitiesForGuard($this->getResources(), $guard),
        ];

        $fineGrained = EnhancedPagePermissionsForm::discoverPages()
            ->concat(EnhancedResourcePermissionsForm::discoverResources())
            ->filter(fn (array $entry): bool => isset($entities[$entry['class']]))
            ->flatMap(fn (array $entry): array => array_keys($entry['options']));

        return collect(parent::getEntitiesPermissionsFor($guard))
            ->merge($fineGrained)
            // Components belong to no panel, so no guard is known for them.
            ->merge(collect(EnhancedComponentPermissionsForm::getComponentPermissionFields())->flatten())
            ->unique()
            ->values()
            ->all();
    }
}
