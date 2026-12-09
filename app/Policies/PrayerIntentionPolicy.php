<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PrayerIntention;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class PrayerIntentionPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PrayerIntention');
    }

    public function view(AuthUser $authUser, PrayerIntention $prayerIntention): bool
    {
        return $authUser->can('View:PrayerIntention');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PrayerIntention');
    }

    public function update(AuthUser $authUser, PrayerIntention $prayerIntention): bool
    {
        return $authUser->can('Update:PrayerIntention');
    }

    public function delete(AuthUser $authUser, PrayerIntention $prayerIntention): bool
    {
        return $authUser->can('Delete:PrayerIntention');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PrayerIntention');
    }

    public function restore(AuthUser $authUser, PrayerIntention $prayerIntention): bool
    {
        return $authUser->can('Restore:PrayerIntention');
    }

    public function forceDelete(AuthUser $authUser, PrayerIntention $prayerIntention): bool
    {
        return $authUser->can('ForceDelete:PrayerIntention');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PrayerIntention');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PrayerIntention');
    }

    public function replicate(AuthUser $authUser, PrayerIntention $prayerIntention): bool
    {
        return $authUser->can('Replicate:PrayerIntention');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PrayerIntention');
    }
}
