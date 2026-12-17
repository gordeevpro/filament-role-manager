<?php

namespace GordeevPro\StarterKit\Permissions;

use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use GordeevPro\StarterKit\Permissions\Console\SyncPermissionsCommand;
use GordeevPro\StarterKit\Permissions\PermissionRegistry;
use GordeevPro\StarterKit\Permissions\Policies\RolePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\PermissionRegistrar;

class PermissionsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PermissionRegistry::class);
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'starter-kit');
        $this->loadTranslationsFrom(__DIR__.'/../../resources/lang', 'starter-kit');

        FilamentAsset::register([
            Js::make('permissions-editor', __DIR__.'/../../resources/dist/permissions-editor.js'),
        ], package: 'gordeevpro/filament-gsk-core');

        $this->registerRolePolicy();

        if ($this->app->runningInConsole()) {
            $this->commands([SyncPermissionsCommand::class]);
        }
    }

    private function registerRolePolicy(): void
    {
        $role = $this->app->make(PermissionRegistrar::class)->getRoleClass();

        if (! array_key_exists($role, Gate::policies())) {
            Gate::policy($role, RolePolicy::class);
        }
    }
}
