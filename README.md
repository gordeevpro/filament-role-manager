![Role Manager for Filament by Gordeev.Pro](docs/cover.jpg)

# Role Manager for Filament

Manage Spatie roles and panel permissions from a structured Filament resource with section-based permission toggles and automatic Artisan discovery.

**Filament 5** · Laravel 13 · PHP 8.4+ · Spatie Permission 8 · Apache-2.0 · [Русская инструкция](README.ru.md)

| Light mode | Dark mode |
| --- | --- |
| [![Role permissions matrix in light mode](docs/preview.png)](docs/preview.png) | [![Role permissions matrix in dark mode](docs/dark.png)](docs/dark.png) |

[View the mobile layout](docs/mobile.png)

## Installation

Install the package via Composer and publish the Filament assets:

```sh
composer require gordeevpro/filament-role-manager
php artisan filament:assets
```

## Setup

1. Configure `spatie/laravel-permission` 8 first: publish and run its migrations once, add the `HasRoles` trait to your authenticatable user model, and make sure the permission guard matches your Filament panel guard.
2. Register `RoleResource` in your panel provider (review existing role policies before enabling it in production):

```php
use GordeevPro\StarterKit\Filament\Roles\RoleResource;

return $panel
    ->resources([
        RoleResource::class,
    ]);
```

3. Synchronize discovered panel permissions using the bundled Artisan command (replace `admin` with your panel ID):

```sh
php artisan gordeev:permissions --panel=admin
```

The command registers permissions for your resources, pages, and widgets and grants the built-in `super-admin` role full access.

## Verification

Open the Roles resource in your panel with both a role administrator account and a restricted account to confirm that permissions enforce access as expected and section toggles persist cleanly.

## Compatibility

Tested standalone with Filament 5.11.4, Laravel 13, Spatie Laravel Permission 8, and PHP 8.4+. The package does not require the full Gordeev Starter Kit application and keeps the `GordeevPro\StarterKit` namespace for backward compatibility.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
