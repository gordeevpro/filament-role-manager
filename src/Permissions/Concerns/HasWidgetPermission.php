<?php

namespace GordeevPro\StarterKit\Permissions\Concerns;

use Filament\Facades\Filament;
use Illuminate\Support\Str;

trait HasWidgetPermission
{
    public static function getPermissionName(): string
    {
        return 'view:'.Str::camel(class_basename(static::class));
    }

    public static function getPermissionLabel(): string
    {
        return Str::headline(class_basename(static::class));
    }

    public static function canView(): bool
    {
        $user = Filament::auth()->user();

        return $user !== null ? $user->can(static::getPermissionName()) : parent::canView();
    }
}
