<?php

namespace Agroezinger\FilamentShieldEnhanced\Tests\Fixtures;

use Filament\Pages\Page;

class CataloguePage extends Page
{
    protected string $view = 'catalogue-page';

    public static function getShieldPagePermissions(): array
    {
        return ['view', 'editSettings'];
    }
}
