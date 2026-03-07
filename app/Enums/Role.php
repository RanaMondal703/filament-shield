<?php

namespace App\Enums;

enum Role: string
{
    case STUDENT = 'student';
    case TEACHER = 'teacher';
    case STAFF = 'staff';
    case ADMIN = 'admin';
    case OTHER = 'other';
}
