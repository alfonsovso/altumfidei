<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ConscienceQuestion;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ConscienceQuestionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ConscienceQuestion');
    }

    public function view(AuthUser $authUser, ConscienceQuestion $conscienceQuestion): bool
    {
        return $authUser->can('View:ConscienceQuestion');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ConscienceQuestion');
    }

    public function update(AuthUser $authUser, ConscienceQuestion $conscienceQuestion): bool
    {
        return $authUser->can('Update:ConscienceQuestion');
    }

    public function delete(AuthUser $authUser, ConscienceQuestion $conscienceQuestion): bool
    {
        return $authUser->can('Delete:ConscienceQuestion');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ConscienceQuestion');
    }

    public function restore(AuthUser $authUser, ConscienceQuestion $conscienceQuestion): bool
    {
        return $authUser->can('Restore:ConscienceQuestion');
    }

    public function forceDelete(AuthUser $authUser, ConscienceQuestion $conscienceQuestion): bool
    {
        return $authUser->can('ForceDelete:ConscienceQuestion');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ConscienceQuestion');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ConscienceQuestion');
    }

    public function replicate(AuthUser $authUser, ConscienceQuestion $conscienceQuestion): bool
    {
        return $authUser->can('Replicate:ConscienceQuestion');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ConscienceQuestion');
    }
}
