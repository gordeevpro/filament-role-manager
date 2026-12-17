<?php

namespace GordeevPro\StarterKit\Permissions\Console;

use Filament\Facades\Filament;
use GordeevPro\StarterKit\Permissions\PermissionRegistry;
use GordeevPro\StarterKit\Permissions\Roles;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\Permission\PermissionRegistrar;

#[Signature('gordeev:permissions {--panel= : Filament panel id, the default panel when empty}')]
#[Description('Creates the permissions of the panel sections, pages, widgets and custom actions and gives the super admin every permission. Deletes nothing.')]
class SyncPermissionsCommand extends Command
{
    public function getDescription(): string
    {
        if (! app()->bound('translator')) {
            return parent::getDescription();
        }

        $locale = (string) config('app.locale', 'en');

        foreach (['filament-gsk-commands.gordeev.permissions', 'starter-kit::permissions.console.description'] as $key) {
            $translated = __($key, [], $locale);

            if (is_string($translated) && $translated !== $key) {
                return $translated;
            }
        }

        return parent::getDescription();
    }

    public function handle(PermissionRegistry $registry, PermissionRegistrar $registrar): int
    {
        $panel = filled($this->option('panel')) ? Filament::getPanel((string) $this->option('panel')) : Filament::getDefaultPanel();
        $guard = $panel->getAuthGuard();
        $permissionModel = $registrar->getPermissionClass();
        $roleModel = $registrar->getRoleClass();

        $existing = $permissionModel::query()->where('guard_name', $guard)->pluck('name')->all();
        $created = array_values(array_diff($registry->names($panel), $existing));

        foreach ($created as $name) {
            $permissionModel::query()->create(['name' => $name, 'guard_name' => $guard]);
        }

        $registrar->forgetCachedPermissions();

        $superAdmin = $roleModel::findOrCreate(Roles::superAdmin(), $guard);
        $all = $permissionModel::query()->where('guard_name', $guard)->pluck('name')->all();
        $granted = array_values(array_diff($all, $superAdmin->permissions()->pluck('name')->all()));

        if ($granted !== []) {
            $superAdmin->givePermissionTo($granted);
        }

        $registrar->forgetCachedPermissions();

        $this->info(__('starter-kit::permissions.console.done', ['created' => count($created), 'granted' => count($granted)]));

        return self::SUCCESS;
    }
}
