# Changelog

All notable changes to `filament-shield-enhanced` will be documented in this file.

## [Unreleased]

## [0.5.2] - 2026-12-31

### Fixed
- **Generated headings in the role form**: a heading derived from the field name, such as "Page permissions club settings", appeared above every checkbox list of `EnhancedPagePermissionsForm`, `EnhancedResourcePermissionsForm` and `EnhancedComponentPermissionsForm`. The section title is now the list's label and is hidden visually by default; screen readers still announce it.

### Added
- Config option `ui.show_checkbox_list_labels` (default `false`): set it to `true` to show the section title above each checkbox list. Published config files without the key keep it hidden.

## [0.5.1] - 2026-12-29

Replaces 0.5.0, which was withdrawn.

### Fixed
- **Compatibility with filament-shield 4.4**: Shield's role pages now only save permissions listed by `FilamentShield::getEntitiesPermissionsFor()`, which didn't know the fine-grained page, resource and component permissions. In a RoleResource published with Shield 4.4, checking them had no effect and they could not be revoked. They are now part of that list. Role pages published with an earlier Shield version were not affected.

### Changed
- **The super-admin bypass is bound to the guard**: `HasPageShield`, `HasResourceShield` and `HasComponentShield` accepted a `super_admin` role of any guard. The role now has to belong to the guard the user's permissions are checked under, the same rule filament-shield applies since 4.4. With Shield 4.2/4.3 its Gate check still accepts any guard, so the result there does not change while `super_admin.define_via_gate` is on.
- **`bezhansalleh/filament-shield` is limited to `>=4.2.0 <=4.4.1`** (was `^4.2|^4.3`). Newer Shield versions are allowed only after a compatibility check, through a new release of this package.
- Renovate no longer merges filament-shield updates automatically.
- CI: the test suite also runs against filament-shield 4.2.0, 4.3.1, 4.4.0 and 4.4.1.

### Notes
- Shield 4.4.1 limits its role resource to the guards the panel manages. If you published the RoleResource, that fix does not reach your copy: add the guard condition to its `getEloquentQuery()` or publish it again.

## [0.4.2] - 2026-12-28

Re-release of 0.4.1: the GitHub release for 0.4.1 was published with the 0.4.0 version by mistake. No code changes since 0.4.1.

### Added
- CI: the test suite runs on PHP 8.3, 8.4 and 8.5.

### Changed
- README: announces 1.0.0 as the next release, with PHP 8.3 as minimum.

## [0.4.1] - 2026-12-28

### Fixed
- **Catch-all tab label was hardcoded as "Sonstige"**: `EnhancedPagePermissionsForm::make()` and `EnhancedResourcePermissionsForm::make()` now use `ui.labels.misc_group` (default `Miscellaneous`) for Pages/Resources without a navigation group, routed through `__()` so it can be translated via `lang/{locale}.json`. Apps that relied on the German label need to set `misc_group` or add a translation.

## [0.4.0] - 2026-12-28

### Added
- **`getShieldVisiblePermissions()`**: optional hook on Resources that limits the checkboxes `EnhancedResourcePermissionsForm` (and `discoverResources()`) shows for that resource to the listed permission keys. Use it to hide standard Shield permissions that have no effect for a resource (Restore, Replicate, Reorder, …) — Shield's own `resources.manage` can't shrink the list while `policies.merge` is `true`. Opt-in: resources without the method behave exactly as before. **Display-only:** a hidden permission a role already holds is removed when that role is next saved, because the RoleResource syncs the checked boxes. See README "Showing only the permissions that matter".

## [0.3.1] - 2026-09-09

### Fixed
- **Default `ui.labels` were German**: the package config shipped German default labels (copied from an app config) for an English-language package. They are now English and describe what each category lets you do (`Management Areas`, `Function Pages`, `Dashboard Widgets`, `Other Permissions`, `Miscellaneous`) instead of repeating Filament terms.

## [0.3.0] - 2026-09-09

### Added
- **`getShieldPermissionDescriptions()`**: optional hook on Resources/Pages to attach a help text under any individual permission checkbox in the RoleResource UI — including filament-shield's own standard CRUD permissions, not just fine-grained actions. Use it where a checkbox's real-world effect deviates from what its label implies.
- **`NavigationGroupResolver`**: resolves a Resource's/Page's navigation group to a display string, plus the panel's own `->navigationGroups()` order — the building block behind clustering the RoleResource UI the same way the sidebar is grouped.
- **`EnhancedResourcePermissionsForm::discoverResources()` / `EnhancedPagePermissionsForm::discoverPages()`**: now public. Return every Resource's/Page's merged permission options, descriptions, navigation group and sort as plain data, for apps composing a custom grouped RoleResource layout (see README §8c).
- **`ui.group_by_navigation` / `ui.group_sort` / `ui.labels` config keys**: a shared contract for the §8c "group everything by navigation" recipe. Not read by `make()` itself — only meaningful if the consuming app's own `getShieldFormComponents()` reads them.
- **Translatable labels**: every label/description `make()`/`discoverResources()`/`discoverPages()` renders (section titles from `getModelLabel()`, fine-grained action labels/descriptions, `getShieldPermissionDescriptions()` hints) is now routed through Laravel's `__()`. The literal string IS the translation key — drop a matching entry in the consuming app's own `lang/{locale}.json` for a locale where it should read differently; no-op otherwise. filament-shield's own standard CRUD labels were already translated independently of this addon.

### Changed
- **`EnhancedResourcePermissionsForm::make()` / `EnhancedPagePermissionsForm::make()`**: each Resource/Page now gets **one** Section combining filament-shield's own standard permissions with any fine-grained `getShieldResourcePermissions()`/`getShieldPagePermissions()` actions in the same checkbox list, instead of requiring a separate "(Fine-grained)" tab and a `getPageOptions()` de-duplication override on the consuming RoleResource. Sections are now also grouped into sub-tabs by navigation group (previously one flat list). Per-Section checkbox search (`->searchable()`) was removed again — redundant at typical Section sizes. **Breaking for apps following the old README §8a recipe**: the standard Shield "Resources"/"Pages" tabs are meant to be replaced outright now, not kept alongside a separate Enhanced tab.

## [0.2.0] - 2026-09-09

### Added
- **Component permissions**: a third fine-grained permission category alongside Pages and Resources, for arbitrary Livewire components that aren't registered with any Filament panel (e.g. shared widgets dropped into several pages via `@livewire(...)`). Adds `HasComponentShield` (declare via `getShieldComponentPermissions()`, check via `canShield()`/`authorizeShield()`), `ComponentPermissionKeyBuilder` (same three-part `{Prefix}:{Action}:{Subject}` format as pages), `shield:generate-enhanced-components` (discovers components by scanning configurable `components.scan_paths` — there is no panel registry to iterate, unlike Pages/Resources/Widgets), and `EnhancedComponentPermissionsForm` for the published RoleResource. `HasEnhancedRoleForm` now pre-fills component-permission checkboxes too. Extracted from a project-local `filament-shield` fork's `HasComponentShield`/`transformComponents()` — the one capability that fork had with no prior addon equivalent.

### Fixed
- **`canShield()` threw instead of returning `false` for an ungenerated/mismatched permission**: `HasPageShield`, `HasResourceShield` and `HasComponentShield` all preferred Spatie's `hasPermissionTo()`/`hasAnyPermission()` over the Gate-routed `can()` when available on the user model. Those Spatie methods throw `PermissionDoesNotExist` for a permission name with zero matching rows — e.g. a declared action that was renamed, or whose generator hasn't run yet — whereas vanilla filament-shield's own `canAccess()` has always used `can()`, which resolves unknown abilities to `false`. Found while migrating rppt off its `filament-shield` fork onto this addon: a real page's Blade template called `canShield('editAllSettings')` while the page declared `'canEditAllSettings'` — a pre-existing, harmless typo under the fork (silently `false`) that became a hard crash under the addon. All three traits now use `can()` exclusively; a regression test covers a fully Spatie-equipped user checking a never-generated permission.

## [0.1.3] - 2026-08-20

### Fixed
- **Crash when `filament-shield.custom_permissions` is non-empty**: the addon's `buildPermissionKeyUsing()` hook (registered unconditionally in `packageBooted()`, regardless of whether any Page uses the enhanced trait) type-hinted its closure's `$affix` parameter as non-nullable `string`. filament-shield's `resolveCustomPermissionKey()` legitimately invokes the hook with `entity: 'custom'` and `affix: null` (custom permissions have no affix/subject split), causing a `TypeError` the moment an app declared any `custom_permissions` entry — even one that has nothing to do with pages. `$affix` is now nullable; when `null`, the hook returns `null` so filament-shield's own custom-permission formatting runs instead. Added a regression test (`tests/Feature/CustomPermissionsRegressionTest.php`) that reproduces the crash against the unpatched code and asserts it no longer throws.

## [0.1.2] - 2026-07-29

### Changed
- `composer.json`: `bezhansalleh/filament-shield` constraint loosened from the exact pin `4.2.0` to `^4.2|^4.3`, allowing filament-shield 4.3.x. Verified against 4.3.1: the addon only relies on `buildPermissionKeyUsing()` / `defaultPermissionKeyBuilder()` and `Filament::getPanels()`, both unchanged in 4.3.

### Fixed
- **Test suite**: filament-shield 4.3 registers a `Filament::serving()` callback in its service provider (for the new opt-in `enforcePolicies()` feature). The package's Testbench `TestCase` didn't register the core Filament service providers, so `Filament::serving()` failed with `Target class [filament] does not exist` and 12/21 tests broke. Added the missing providers (`Actions`, `Filament`, `Forms`, `Infolists`, `Livewire`, `Notifications`, `Schemas`, `Support`, `Tables`, `Widgets`), matching the pattern filament-shield itself uses in its own test suite. No impact on production use — apps with a real panel already provide this binding.

## [0.1.0] - 2026-06-20

### Added
- **`HasResourceShield` trait** — add to any Filament `Resource` class to declare fine-grained custom permissions beyond the standard CRUD policy methods. Provides `canShield(string $action): bool` (with super-admin bypass) and `getShieldPermissions(): array` (action → bool map) as static methods.
- **`ResourcePermissionKeyBuilder`** — builds two-part permission keys (`Action:ModelBasename`, e.g. `ViewContactInfo:Member`) that match filament-shield's own resource permission format. No prefix is added, so custom actions are visually consistent with CRUD permissions.
- **`EnhancedResourcePermissionsForm`** — form builder helper for the published `RoleResource`. Discovers all Resources that declare `getShieldResourcePermissions()` and renders each as a separate `Section` with individual checkboxes — one per declared action. Supports the same label formats as pages (`'action'`, `'action' => 'Label'`, `'action' => ['text' => '...', 'description' => '...']`).
- **`ShieldGenerateEnhancedResources` Artisan command** (`shield:generate-enhanced-resources`) — creates Spatie permission records for every action declared in `getShieldResourcePermissions()`. Accepts `--panel=<id>` or `--all-panels`.
- **`HasEnhancedRoleForm` extended** — `mutateFormDataBeforeFill()` now also pre-fills resource-permission checkboxes in addition to page-permission checkboxes. No change is required in the published `EditRole` page — the trait update is transparent.

## [0.0.5] - 2026-06-10

### Added
- `FilamentShieldEnhancedPlugin` — empty `Plugin` implementation so the addon can optionally be registered via `->plugin(FilamentShieldEnhancedPlugin::make())` on a panel. No functional change; all logic remains in the `ServiceProvider`.

### Changed
- `composer.json`: removed hardcoded `version` field (version is now tracked via git tags only).
- `composer.json`: broadened compatibility — `illuminate/contracts` and `illuminate/support` now accept `^13.0`; `orchestra/testbench` now accepts `^11.0`.

## [0.0.4] - 2026-06-10

### Changed
- README improvements: clarified `getShieldFormComponents()` / `getPageOptions()` integration pattern with updated code examples.

## [0.0.3] - 2026-06-02

### Changed
- **RoleResource integration pattern** (breaking for apps that followed the 0.0.2 instructions):  
  The `Section::make('Pages (Enhanced)')` approach is replaced by two method overrides in the published `RoleResource`:
  - `getShieldFormComponents()` — appends a dedicated **"Seiten (Feinsteuerung)"** tab after Shield's built-in tabs instead of rendering a free-floating section beneath them. The tab shows a badge with the number of enhanced pages.
  - `getPageOptions()` — filters pages that declare `getShieldPagePermissions()` out of Shield's standard "Seiten" tab. Previously `Page:View:*` for enhanced pages appeared in both the standard tab and the enhanced section simultaneously (same permission key, two checkboxes). The override eliminates that duplication: enhanced pages are now managed exclusively in the Enhanced tab.

### Fixed
- **Duplicate `Page:View:*` checkboxes** — Pages implementing `getShieldPagePermissions()` are no longer shown in Shield's built-in "Seiten" tab. Their `view` action (and all others) is managed solely in the new Enhanced tab.

### Migration from 0.0.2

Replace the old static `Section` in `RoleResource.php`:

```php
// Remove this:
Section::make('Pages (Enhanced)')
    ->schema(EnhancedPagePermissionsForm::make())
    ->columnSpanFull(),
```

Add the two method overrides described in [README § 4a](README.md#4a--roleresouce-add-the-enhanced-tab-and-remove-duplicates).

## [0.0.2] - 2026-05-29

### Added
- `getShieldPagePermissions()` now accepts an optional inline help text per action via the array format `'action' => ['text' => '...', 'description' => '...']`. The description is shown below the checkbox in the RoleResource UI using Filament's native `->descriptions()`.
- `HasEnhancedRoleForm` trait for the published `EditRole` page — pre-fills page-permission checkboxes with the role's existing permissions on load.
- `ShieldGenerateEnhancedPages` Artisan command (`shield:generate-enhanced-pages`) is now shipped with the package and no longer needs to be created manually in the application.
- Section titles in the RoleResource now resolve from `$navigationLabel → $title → $heading`, so wizard-style pages (e.g. those with only an instance `$heading`) display a meaningful label.
- Section descriptions now show the page slug instead of the FQCN.
- `getShieldPagePermissions()` supports mixed associative/numeric arrays: `'action'` (auto-label), `'action' => 'Label'`, and `'action' => ['text' => 'Label', 'description' => 'Hint']`.

## [0.0.1] - 2026-05-27

### Added
- `HasPageShield` trait with `getShieldPagePermissions()`, `canShield()`, `getShieldPermissions()`.
- `HasInjectedShieldPermissions` trait for child Livewire components.
- `EnhancedPagePermissionsForm` form builder for published RoleResource.
- `FilamentShieldEnhancedServiceProvider` with non-destructive permission key hook.
- Config file with prefix, separator and UI layout options.
- English translations.
