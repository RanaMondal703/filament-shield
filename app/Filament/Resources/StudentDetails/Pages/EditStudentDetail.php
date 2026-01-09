<?php

namespace App\Filament\Resources\StudentDetails\Pages;

use App\Filament\Resources\StudentDetails\StudentDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentDetail extends EditRecord
{
    protected static string $resource = StudentDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
