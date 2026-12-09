<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Reflection;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ReflectionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Reflection');
    }

    public function view(AuthUser $authUser, Reflection $reflection): bool
    {
        return $authUser->can('View:Reflection');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Reflection');
    }

    public function update(AuthUser $authUser, Reflection $reflection): bool
    {
        return $authUser->can('Update:Reflection');
    }

    public function delete(AuthUser $authUser, Reflection $reflection): bool
    {
        return $authUser->can('Delete:Reflection');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Reflection');
    }

    public function restore(AuthUser $authUser, Reflection $reflection): bool
    {
        return $authUser->can('Restore:Reflection');
    }

    public function forceDelete(AuthUser $authUser, Reflection $reflection): bool
    {
        return $authUser->can('ForceDelete:Reflection');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Reflection');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Reflection');
    }

    public function replicate(AuthUser $authUser, Reflection $reflection): bool
    {
        return $authUser->can('Replicate:Reflection');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Reflection');
    }
}
