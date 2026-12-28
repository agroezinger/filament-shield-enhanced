<?php

use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedPagePermissionsForm;
use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedResourcePermissionsForm;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Support\Collection;

// Entries without a navigation group land in a catch-all tab whose label must
// come from config/translations instead of being hardcoded.

class MiscGroupResource extends \Filament\Resources\Resource
{
    protected static ?string $model = \Illuminate\Foundation\Auth\User::class;
}

class MiscGroupPagesForm extends EnhancedPagePermissionsForm
{
    public static function discoverPages(): Collection
    {
        return miscGroupEntries(\Filament\Pages\Dashboard::class);
    }
}

class MiscGroupResourcesForm extends EnhancedResourcePermissionsForm
{
    public static function discoverResources(): Collection
    {
        return miscGroupEntries(MiscGroupResource::class);
    }
}

function miscGroupEntries(string $class): Collection
{
    return collect(['', 'Settings'])->map(fn (string $group): array => [
        'class'           => $class,
        'options'         => ['View:Dashboard' => 'View'],
        'descriptions'    => [],
        'navigationGroup' => $group,
        'navigationSort'  => 0,
    ]);
}

/** @return list<string> */
function miscGroupTabLabels(string $form): array
{
    $tabs = $form::make()[0];
    $children = (new ReflectionProperty($tabs, 'childComponents'))->getValue($tabs);

    return array_map(fn (Tab $tab): string => $tab->getLabel(), array_values($children['default']));
}

beforeEach(fn () => Filament::setCurrentPanel(Panel::make()->id('test')));

dataset('forms', [
    'pages'     => [MiscGroupPagesForm::class],
    'resources' => [MiscGroupResourcesForm::class],
]);

it('uses the English default label', function (string $form) {
    expect(miscGroupTabLabels($form))->toEqualCanonicalizing(['Miscellaneous', 'Settings']);
})->with('forms');

it('uses the configured misc_group label', function (string $form) {
    config(['filament-shield-enhanced.ui.labels.misc_group' => 'Other']);

    expect(miscGroupTabLabels($form))->toEqualCanonicalizing(['Other', 'Settings']);
})->with('forms');

it('falls back when the app config has no labels', function (string $form) {
    config(['filament-shield-enhanced.ui' => []]);

    expect(miscGroupTabLabels($form))->toEqualCanonicalizing(['Miscellaneous', 'Settings']);
})->with('forms');

it('translates the label for the current locale', function (string $form) {
    app('translator')->addLines(['*.Miscellaneous' => 'Divers'], 'fr');
    app()->setLocale('fr');

    expect(miscGroupTabLabels($form))->toEqualCanonicalizing(['Divers', 'Settings']);
})->with('forms');
