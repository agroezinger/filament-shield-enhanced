<?php

use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedComponentPermissionsForm;
use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedPagePermissionsForm;
use Agroezinger\FilamentShieldEnhanced\Forms\EnhancedResourcePermissionsForm;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CatalogueComponent;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CataloguePage;
use Agroezinger\FilamentShieldEnhanced\Tests\Fixtures\CatalogueResource;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Panel;

// Filament treats an empty label as "not set" and shows one generated from the
// field name ("Page permissions catalogue page") above every checkbox list.

beforeEach(fn () => Filament::setCurrentPanel(Panel::make()->id('test')));

function checkboxListOf(string $form, string $class): CheckboxList
{
    $section = (new ReflectionMethod($form, 'buildSection'))->invoke(null, [
        'class'        => $class,
        'options'      => ['View:Test' => 'View'],
        'descriptions' => [],
        'permissions'  => [['key' => 'View:Test', 'label' => 'View']],
    ]);

    return (new ReflectionProperty($section, 'childComponents'))->getValue($section)['default'][0];
}

dataset('permission forms', [
    'pages'      => [EnhancedPagePermissionsForm::class, CataloguePage::class],
    'resources'  => [EnhancedResourcePermissionsForm::class, CatalogueResource::class],
    'components' => [EnhancedComponentPermissionsForm::class, CatalogueComponent::class],
]);

it('hides the checkbox list label by default and does not derive it from the field name', function (string $form, string $class) {
    $list = checkboxListOf($form, $class);

    expect(config('filament-shield-enhanced.ui.show_checkbox_list_labels'))->toBeFalse()
        ->and($list->isLabelHidden())->toBeTrue()
        ->and($list->getLabel())->not->toBeEmpty()->not->toContain('permissions');
})->with('permission forms');

it('keeps the label hidden when a published config lacks the option', function (string $form, string $class) {
    config(['filament-shield-enhanced.ui' => []]);

    expect(checkboxListOf($form, $class)->isLabelHidden())->toBeTrue();
})->with('permission forms');

it('shows the label when the option is enabled', function (string $form, string $class) {
    config(['filament-shield-enhanced.ui.show_checkbox_list_labels' => true]);

    expect(checkboxListOf($form, $class)->isLabelHidden())->toBeFalse();
})->with('permission forms');
