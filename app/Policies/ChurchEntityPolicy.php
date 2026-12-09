<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ChurchEntity;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ChurchEntityPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ChurchEntity');
    }

    public function view(AuthUser $authUser, ChurchEntity $churchEntity): bool
    {
        return $authUser->can('View:ChurchEntity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ChurchEntity');
    }

    public function update(AuthUser $authUser, ChurchEntity $churchEntity): bool
    {
        return $authUser->can('Update:ChurchEntity');
    }

    public function delete(AuthUser $authUser, ChurchEntity $churchEntity): bool
    {
        return $authUser->can('Delete:ChurchEntity');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ChurchEntity');
    }

    public function restore(AuthUser $authUser, ChurchEntity $churchEntity): bool
    {
        return $authUser->can('Restore:ChurchEntity');
    }

    public function forceDelete(AuthUser $authUser, ChurchEntity $churchEntity): bool
    {
        return $authUser->can('ForceDelete:ChurchEntity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ChurchEntity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ChurchEntity');
    }

    public function replicate(AuthUser $authUser, ChurchEntity $churchEntity): bool
    {
        return $authUser->can('Replicate:ChurchEntity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ChurchEntity');
    }
}
