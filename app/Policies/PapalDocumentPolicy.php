<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PapalDocument;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PapalDocumentPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PapalDocument');
    }

    public function view(AuthUser $authUser, PapalDocument $papalDocument): bool
    {
        return $authUser->can('View:PapalDocument');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PapalDocument');
    }

    public function update(AuthUser $authUser, PapalDocument $papalDocument): bool
    {
        return $authUser->can('Update:PapalDocument');
    }

    public function delete(AuthUser $authUser, PapalDocument $papalDocument): bool
    {
        return $authUser->can('Delete:PapalDocument');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PapalDocument');
    }

    public function restore(AuthUser $authUser, PapalDocument $papalDocument): bool
    {
        return $authUser->can('Restore:PapalDocument');
    }

    public function forceDelete(AuthUser $authUser, PapalDocument $papalDocument): bool
    {
        return $authUser->can('ForceDelete:PapalDocument');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PapalDocument');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PapalDocument');
    }

    public function replicate(AuthUser $authUser, PapalDocument $papalDocument): bool
    {
        return $authUser->can('Replicate:PapalDocument');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PapalDocument');
    }
}
