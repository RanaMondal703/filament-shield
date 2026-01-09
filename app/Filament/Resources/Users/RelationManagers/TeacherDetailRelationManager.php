<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Filament\Resources\TeacherDetails\TeacherDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class TeacherDetailRelationManager extends RelationManager
{
    protected static string $relationship = 'teacherDetail';

    protected static ?string $relatedResource = TeacherDetailResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
