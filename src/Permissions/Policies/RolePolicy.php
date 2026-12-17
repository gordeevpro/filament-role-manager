<?php

namespace GordeevPro\StarterKit\Permissions\Policies;

use GordeevPro\StarterKit\Permissions\Roles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as AuthUser;

class RolePolicy
{
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('viewAny:role');
    }

    public function view(AuthUser $authUser, Model $role): bool
    {
        return $authUser->can('view:role');
    }

    public function update(AuthUser $authUser, Model $role): bool
    {
        return $authUser->can('update:role');
    }

    public function delete(AuthUser $authUser, Model $role): bool
    {
        return $authUser->can('delete:role') && ! Roles::isBuiltIn((string) $role->getAttribute('name'));
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('deleteAny:role');
    }
}
