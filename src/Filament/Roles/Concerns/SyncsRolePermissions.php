<?php

namespace GordeevPro\StarterKit\Filament\Roles\Concerns;

use Filament\Facades\Filament;
use GordeevPro\StarterKit\Permissions\Roles;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\PermissionRegistrar;

trait SyncsRolePermissions
{
    protected ?array $submittedPermissions = null;

    protected function pullPermissions(array $data): array
    {
        $this->submittedPermissions = array_key_exists('permissions', $data)
            ? array_values(array_unique(array_filter((array) $data['permissions'], 'is_string')))
            : null;

        unset($data['permissions']);

        return $data;
    }

    protected function pushPermissions(Model $role): void
    {
        $name = (string) $role->getAttribute('name');

        if ($this->submittedPermissions === null || Roles::isSuperAdmin($name)) {
            return;
        }

        $guard = (string) $role->getAttribute('guard_name');
        $current = $role->permissions()->pluck('name')->all();
        $wanted = array_values(array_intersect($this->submittedPermissions, Roles::availablePermissions($guard)));
        $added = array_diff($wanted, $current);
        $user = Filament::auth()->user();

        if ($added !== [] && ! $this->actsAsSuperAdmin()) {
            $wanted = array_values(array_diff($wanted, array_filter($added, fn (string $permission): bool => ! $user?->can($permission))));
        }

        $model = Roles::permissionModel();

        $role->syncPermissions(array_map(fn (string $permission): Model => $model::findOrCreate($permission, $guard), $wanted));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function actsAsSuperAdmin(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null && method_exists($user, 'hasRole') && $user->hasRole(Roles::superAdmin());
    }
}
