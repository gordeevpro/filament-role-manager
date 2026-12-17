<?php

namespace GordeevPro\StarterKit\Filament\Roles\Pages;

use Filament\Resources\Pages\ListRecords;
use GordeevPro\StarterKit\Filament\Roles\RoleResource;

class ListRoles extends ListRecords
{
    protected static string $resource = RoleResource::class;

    public function getSubheading(): ?string
    {
        return __('starter-kit::permissions.section');
    }
}
