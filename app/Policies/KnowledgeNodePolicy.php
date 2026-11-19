<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\KnowledgeNode;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class KnowledgeNodePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KnowledgeNode');
    }

    public function view(AuthUser $authUser, KnowledgeNode $knowledgeNode): bool
    {
        return $authUser->can('View:KnowledgeNode');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KnowledgeNode');
    }

    public function update(AuthUser $authUser, KnowledgeNode $knowledgeNode): bool
    {
        return $authUser->can('Update:KnowledgeNode');
    }

    public function delete(AuthUser $authUser, KnowledgeNode $knowledgeNode): bool
    {
        return $authUser->can('Delete:KnowledgeNode');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KnowledgeNode');
    }

    public function restore(AuthUser $authUser, KnowledgeNode $knowledgeNode): bool
    {
        return $authUser->can('Restore:KnowledgeNode');
    }

    public function forceDelete(AuthUser $authUser, KnowledgeNode $knowledgeNode): bool
    {
        return $authUser->can('ForceDelete:KnowledgeNode');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KnowledgeNode');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KnowledgeNode');
    }

    public function replicate(AuthUser $authUser, KnowledgeNode $knowledgeNode): bool
    {
        return $authUser->can('Replicate:KnowledgeNode');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KnowledgeNode');
    }
}
