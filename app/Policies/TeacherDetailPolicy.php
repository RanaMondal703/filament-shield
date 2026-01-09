<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\TeacherDetail;
use Illuminate\Auth\Access\HandlesAuthorization;

class TeacherDetailPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TeacherDetail');
    }

    public function view(AuthUser $authUser, TeacherDetail $teacherDetail): bool
    {
        return $authUser->can('View:TeacherDetail');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TeacherDetail');
    }

    public function update(AuthUser $authUser, TeacherDetail $teacherDetail): bool
    {
        return $authUser->can('Update:TeacherDetail');
    }

    public function delete(AuthUser $authUser, TeacherDetail $teacherDetail): bool
    {
        return $authUser->can('Delete:TeacherDetail');
    }

    public function restore(AuthUser $authUser, TeacherDetail $teacherDetail): bool
    {
        return $authUser->can('Restore:TeacherDetail');
    }

    public function forceDelete(AuthUser $authUser, TeacherDetail $teacherDetail): bool
    {
        return $authUser->can('ForceDelete:TeacherDetail');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TeacherDetail');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TeacherDetail');
    }

    public function replicate(AuthUser $authUser, TeacherDetail $teacherDetail): bool
    {
        return $authUser->can('Replicate:TeacherDetail');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TeacherDetail');
    }

}