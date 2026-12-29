<?php

namespace Agroezinger\FilamentShieldEnhanced\Tests\Fixtures;

use Agroezinger\FilamentShieldEnhanced\Traits\HasComponentShield;
use Livewire\Component;

class CatalogueComponent extends Component
{
    use HasComponentShield;

    public static function getShieldComponentPermissions(): array
    {
        return ['delete'];
    }
}
