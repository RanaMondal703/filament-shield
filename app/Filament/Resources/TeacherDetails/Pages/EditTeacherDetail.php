<?php

namespace App\Filament\Resources\TeacherDetails\Pages;

use App\Filament\Resources\TeacherDetails\TeacherDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacherDetail extends EditRecord
{
    protected static string $resource = TeacherDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
