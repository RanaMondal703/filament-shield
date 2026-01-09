<?php

namespace App\Filament\Resources\StudentDetails\Pages;

use App\Filament\Resources\StudentDetails\StudentDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentDetails extends ListRecords
{
    protected static string $resource = StudentDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
