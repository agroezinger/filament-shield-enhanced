<?php

namespace Agroezinger\FilamentShieldEnhanced\Tests\Fixtures;

use Agroezinger\FilamentShieldEnhanced\Traits\HasPageShield;
use Filament\Pages\Page;

class GuardedPage extends Page
{
    use HasPageShield;

    protected string $view = 'guarded-page';

    public static function getShieldPagePermissions(): array
    {
        return ['view', 'editSettings'];
    }
}
