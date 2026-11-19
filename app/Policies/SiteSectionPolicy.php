<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\SiteSection;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class SiteSectionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SiteSection');
    }

    public function view(AuthUser $authUser, SiteSection $siteSection): bool
    {
        return $authUser->can('View:SiteSection');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SiteSection');
    }

    public function update(AuthUser $authUser, SiteSection $siteSection): bool
    {
        return $authUser->can('Update:SiteSection');
    }

    public function delete(AuthUser $authUser, SiteSection $siteSection): bool
    {
        return $authUser->can('Delete:SiteSection');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:SiteSection');
    }

    public function restore(AuthUser $authUser, SiteSection $siteSection): bool
    {
        return $authUser->can('Restore:SiteSection');
    }

    public function forceDelete(AuthUser $authUser, SiteSection $siteSection): bool
    {
        return $authUser->can('ForceDelete:SiteSection');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SiteSection');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SiteSection');
    }

    public function replicate(AuthUser $authUser, SiteSection $siteSection): bool
    {
        return $authUser->can('Replicate:SiteSection');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SiteSection');
    }
}
