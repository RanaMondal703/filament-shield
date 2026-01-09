<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Filament\Resources\StudentDetails\StudentDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class StudentDetailRelationManager extends RelationManager
{
    protected static string $relationship = 'studentDetail';

    protected static ?string $relatedResource = StudentDetailResource::class;

    public static function canViewForRecord(
        Model $ownerRecord,
        string $pageClass
    ): bool {
        return $ownerRecord->hasRole('student');
    }   


    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
