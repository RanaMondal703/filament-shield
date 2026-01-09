<?php

namespace App\Filament\Resources\TeacherDetails\Pages;

use App\Filament\Resources\TeacherDetails\TeacherDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTeacherDetails extends ListRecords
{
    protected static string $resource = TeacherDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
