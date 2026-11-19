<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\UiText;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UiTextPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UiText');
    }

    public function view(AuthUser $authUser, UiText $uiText): bool
    {
        return $authUser->can('View:UiText');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UiText');
    }

    public function update(AuthUser $authUser, UiText $uiText): bool
    {
        return $authUser->can('Update:UiText');
    }

    public function delete(AuthUser $authUser, UiText $uiText): bool
    {
        return $authUser->can('Delete:UiText');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:UiText');
    }

    public function restore(AuthUser $authUser, UiText $uiText): bool
    {
        return $authUser->can('Restore:UiText');
    }

    public function forceDelete(AuthUser $authUser, UiText $uiText): bool
    {
        return $authUser->can('ForceDelete:UiText');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:UiText');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:UiText');
    }

    public function replicate(AuthUser $authUser, UiText $uiText): bool
    {
        return $authUser->can('Replicate:UiText');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:UiText');
    }
}
