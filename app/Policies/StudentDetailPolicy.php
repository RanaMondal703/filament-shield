<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\StudentDetail;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentDetailPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:StudentDetail');
    }

    public function view(AuthUser $authUser, StudentDetail $studentDetail): bool
    {
        return $authUser->can('View:StudentDetail');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:StudentDetail');
    }

    public function update(AuthUser $authUser, StudentDetail $studentDetail): bool
    {
        return $authUser->can('Update:StudentDetail');
    }

    public function delete(AuthUser $authUser, StudentDetail $studentDetail): bool
    {
        return $authUser->can('Delete:StudentDetail');
    }

    public function restore(AuthUser $authUser, StudentDetail $studentDetail): bool
    {
        return $authUser->can('Restore:StudentDetail');
    }

    public function forceDelete(AuthUser $authUser, StudentDetail $studentDetail): bool
    {
        return $authUser->can('ForceDelete:StudentDetail');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:StudentDetail');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:StudentDetail');
    }

    public function replicate(AuthUser $authUser, StudentDetail $studentDetail): bool
    {
        return $authUser->can('Replicate:StudentDetail');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:StudentDetail');
    }

}