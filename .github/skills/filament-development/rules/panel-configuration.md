# Panel Configuration

Source: https://filamentphp.com/docs/5.x/panel-configuration
Source: https://filamentphp.com/docs/5.x/users/overview

## Panel Provider Location

Each panel has its own service provider in `app/Providers/Filament/`. Create a new panel with:

```bash
php artisan make:filament-panel app
```

## Core Panel Setup

```php
use Filament\Panel;
use Filament\Support\Enums\Width;

public function panel(Panel $panel): Panel
{
    return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->login()
        ->registration()
        ->passwordReset()
        ->emailVerification()
        ->profile()
        ->colors(['primary' => Color::Amber])
        ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
        ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
        ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
        ->middleware([
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            AuthenticateSession::class,
            ShareErrorsFromSession::class,
            VerifyCsrfToken::class,
            SubstituteBindings::class,
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
        ])
        ->authMiddleware([Authenticate::class]);
}
```

## SPA Mode

Enable for better UX — uses Livewire's `wire:navigate`:

```php
->spa()                                  // basic SPA mode
->spa(hasPrefetching: true)              // also prefetch on link hover
```

Exclude specific URLs from SPA navigation:

```php
->spa()
->spaUrlExceptions([
    '*/admin/reports/*',                 // wildcard pattern
])
```

> **Warning:** Prefetching heavy pages increases server load. Use judiciously.

## Database Transactions

Wrap all panel operations in DB transactions (recommended for data integrity):

```php
->databaseTransactions()
```

Opt specific actions/pages out:

```php
// Action
CreateAction::make()->databaseTransaction(false)

// Page
class CreatePost extends CreateRecord
{
    protected ?bool $hasDatabaseTransactions = false;
}
```

## Unsaved Changes Alert

Warn users before leaving a page with unsaved changes:

```php
->unsavedChangesAlerts()
```

## Content Width

```php
->maxContentWidth(Width::Full)               // remove max-width limit
->simplePageMaxContentWidth(Width::Small)    // login/register pages
```

## Navigation

```php
->navigationGroups([
    NavigationGroup::make('Shop')
        ->icon('heroicon-o-shopping-cart'),
    NavigationGroup::make('Settings')
        ->icon('heroicon-o-cog')
        ->collapsed(),
])
```

## Assets

Register panel-specific CSS/JS:

```php
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;

->assets([
    Css::make('custom-stylesheet', resource_path('css/custom.css')),
    Js::make('custom-script', resource_path('js/custom.js')),
])
```

Run `php artisan filament:assets` after registering.

## Lifecycle Hook

Run code on every request within the panel:

```php
->bootUsing(function (Panel $panel): void {
    // e.g. set locale, share data
})
```

## Render Hooks

Inject Blade content at specific positions in the panel layout:

```php
use Filament\View\PanelsRenderHook;

->renderHook(
    PanelsRenderHook::BODY_START,
    fn (): string => Blade::render('@livewire(\'livewire-ui-modal\')'),
)
```

## Users & Authorization

### Implementing FilamentUser (required for production)

```php
<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    public function canAccessPanel(Panel $panel): bool
    {
        // Multi-panel example: strict check for admin, open for others
        if ($panel->getId() === 'admin') {
            return $this->hasRole('admin') && $this->hasVerifiedEmail();
        }

        return $this->hasVerifiedEmail();
    }
}
```

### HasName and HasAvatar

```php
use Filament\Models\Contracts\HasName;
use Filament\Models\Contracts\HasAvatar;

class User extends Authenticatable implements FilamentUser, HasName, HasAvatar
{
    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url;
    }
}
```

### Multi-tenancy

Enable multi-tenancy (e.g. team-based scoping) in the panel:

```php
->tenant(Team::class)
->tenantRegistration(RegisterTeam::class)
->tenantProfile(EditTeamProfile::class)
```

The model must implement `HasTenants`:
```php
use Filament\Models\Contracts\HasTenants;
use Illuminate\Support\Collection;

class User extends Authenticatable implements FilamentUser, HasTenants
{
    public function getTenants(Panel $panel): array | Collection
    {
        return $this->teams;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->teams->contains($tenant);
    }
}
```
