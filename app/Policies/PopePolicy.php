<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Pope;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PopePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Pope');
    }

    public function view(AuthUser $authUser, Pope $pope): bool
    {
        return $authUser->can('View:Pope');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Pope');
    }

    public function update(AuthUser $authUser, Pope $pope): bool
    {
        return $authUser->can('Update:Pope');
    }

    public function delete(AuthUser $authUser, Pope $pope): bool
    {
        return $authUser->can('Delete:Pope');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Pope');
    }

    public function restore(AuthUser $authUser, Pope $pope): bool
    {
        return $authUser->can('Restore:Pope');
    }

    public function forceDelete(AuthUser $authUser, Pope $pope): bool
    {
        return $authUser->can('ForceDelete:Pope');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Pope');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Pope');
    }

    public function replicate(AuthUser $authUser, Pope $pope): bool
    {
        return $authUser->can('Replicate:Pope');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Pope');
    }
}
