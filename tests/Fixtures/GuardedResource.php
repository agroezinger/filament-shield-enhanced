<?php

namespace Agroezinger\FilamentShieldEnhanced\Tests\Fixtures;

use Agroezinger\FilamentShieldEnhanced\Traits\HasResourceShield;
use Filament\Resources\Resource;

class GuardedResource extends Resource
{
    use HasResourceShield;

    protected static ?string $model = CatalogueUser::class;

    public static function getShieldResourcePermissions(): array
    {
        return ['export'];
    }
}
