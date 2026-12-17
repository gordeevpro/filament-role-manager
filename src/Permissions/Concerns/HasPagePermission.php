<?php

namespace GordeevPro\StarterKit\Permissions\Concerns;

use Filament\Facades\Filament;
use Illuminate\Support\Str;

trait HasPagePermission
{
    public static function getPermissionName(): string
    {
        return 'view:'.Str::camel(class_basename(static::class));
    }

    public static function getPermissionLabel(): string
    {
        return (string) static::getNavigationLabel();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess() && parent::shouldRegisterNavigation();
    }

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null ? $user->can(static::getPermissionName()) : parent::canAccess();
    }
}
