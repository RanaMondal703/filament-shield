<?php

namespace App\Filament\Resources\StudentDetails\Pages;

use App\Filament\Resources\StudentDetails\StudentDetailResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentDetail extends CreateRecord
{
    protected static string $resource = StudentDetailResource::class;
}
