<?php

namespace Agroezinger\FilamentShieldEnhanced\Tests\Fixtures;

use Filament\Resources\Resource;

class CatalogueResource extends Resource
{
    protected static ?string $model = CatalogueUser::class;

    public static function getShieldResourcePermissions(): array
    {
        return ['export'];
    }
}
