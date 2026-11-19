<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Saint;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class SaintPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Saint');
    }

    public function view(AuthUser $authUser, Saint $saint): bool
    {
        return $authUser->can('View:Saint');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Saint');
    }

    public function update(AuthUser $authUser, Saint $saint): bool
    {
        return $authUser->can('Update:Saint');
    }

    public function delete(AuthUser $authUser, Saint $saint): bool
    {
        return $authUser->can('Delete:Saint');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Saint');
    }

    public function restore(AuthUser $authUser, Saint $saint): bool
    {
        return $authUser->can('Restore:Saint');
    }

    public function forceDelete(AuthUser $authUser, Saint $saint): bool
    {
        return $authUser->can('ForceDelete:Saint');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Saint');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Saint');
    }

    public function replicate(AuthUser $authUser, Saint $saint): bool
    {
        return $authUser->can('Replicate:Saint');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Saint');
    }
}
