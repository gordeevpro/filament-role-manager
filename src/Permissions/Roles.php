<?php

namespace GordeevPro\StarterKit\Permissions;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class Roles
{
    public static function superAdmin(): string
    {
        return (string) config('filament-gsk-core.permissions.super_admin', 'super_admin');
    }

    public static function isSuperAdmin(?string $name): bool
    {
        return $name !== null && $name === static::superAdmin();
    }

    public static function builtIn(?string $name): ?BuiltInRole
    {
        $enum = static::enum();

        if ($name === null || $enum === null) {
            return null;
        }

        $role = $enum::tryFrom($name);

        return $role instanceof BuiltInRole ? $role : null;
    }

    public static function isBuiltIn(?string $name): bool
    {
        return static::isSuperAdmin($name) || static::builtIn($name) !== null;
    }

    public static function builtInCases(): array
    {
        $enum = static::enum();

        if ($enum === null) {
            return [];
        }

        return array_values(array_filter($enum::cases(), fn (mixed $case): bool => $case instanceof BuiltInRole));
    }

    public static function label(?string $name): string
    {
        if ($name === null) {
            return '';
        }

        if ($role = static::builtIn($name)) {
            return (string) $role->getLabel();
        }

        if (static::isSuperAdmin($name)) {
            return __('starter-kit::permissions.super_admin.label');
        }

        return preg_match('/^[a-z0-9_]+$/', $name) === 1 ? Str::headline($name) : $name;
    }

    public static function description(?string $name): string
    {
        if ($role = static::builtIn($name)) {
            return (string) $role->getDescription();
        }

        if (static::isSuperAdmin($name)) {
            return __('starter-kit::permissions.super_admin.description');
        }

        return __('starter-kit::permissions.custom_role');
    }

    public static function color(?string $name): string
    {
        if ($role = static::builtIn($name)) {
            return (string) $role->getColor();
        }

        return static::isSuperAdmin($name) ? 'danger' : 'gray';
    }

    public static function icon(?string $name): string|BackedEnum
    {
        if ($role = static::builtIn($name)) {
            return $role->getIcon() ?? Heroicon::OutlinedUserGroup;
        }

        return static::isSuperAdmin($name) ? Heroicon::OutlinedSparkles : Heroicon::OutlinedUserGroup;
    }

    public static function rank(?string $name): int
    {
        if ($role = static::builtIn($name)) {
            return $role->rank();
        }

        return static::isSuperAdmin($name) ? PHP_INT_MAX : 0;
    }

    public static function namesMatching(string $search): array
    {
        $search = mb_strtolower(trim($search));

        if ($search === '') {
            return [];
        }

        $names = array_map(fn (BuiltInRole $role): string => (string) $role->value, static::builtInCases());

        if (! in_array(static::superAdmin(), $names, true)) {
            $names[] = static::superAdmin();
        }

        return array_values(array_filter($names, fn (string $name): bool => str_contains(mb_strtolower(static::label($name)), $search)));
    }

    public static function availablePermissions(string $guard): array
    {
        return array_values(array_unique([
            ...app(PermissionRegistry::class)->names(),
            ...static::permissionModel()::query()->where('guard_name', $guard)->pluck('name')->all(),
        ]));
    }

    public static function usersCount(Model $role): int
    {
        return $role->users()->count();
    }

    public static function roleModel(): string
    {
        return app(PermissionRegistrar::class)->getRoleClass();
    }

    public static function permissionModel(): string
    {
        return app(PermissionRegistrar::class)->getPermissionClass();
    }

    public static function guard(): string
    {
        return Filament::getCurrentOrDefaultPanel()?->getAuthGuard() ?? (string) config('auth.defaults.guard', 'web');
    }

    private static function enum(): ?string
    {
        $enum = config('filament-gsk-core.permissions.roles');

        return is_string($enum) && enum_exists($enum) && is_subclass_of($enum, BackedEnum::class) ? $enum : null;
    }
}
