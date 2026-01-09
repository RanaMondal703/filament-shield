<?php

namespace App\Filament\Resources\TeacherDetails;

use App\Filament\Resources\TeacherDetails\Pages\CreateTeacherDetail;
use App\Filament\Resources\TeacherDetails\Pages\EditTeacherDetail;
use App\Filament\Resources\TeacherDetails\Pages\ListTeacherDetails;
use App\Filament\Resources\TeacherDetails\Schemas\TeacherDetailForm;
use App\Filament\Resources\TeacherDetails\Tables\TeacherDetailsTable;
use App\Models\TeacherDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TeacherDetailResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $model = TeacherDetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TeacherDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherDetailsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeacherDetails::route('/'),
            'create' => CreateTeacherDetail::route('/create'),
            'edit' => EditTeacherDetail::route('/{record}/edit'),
        ];
    }
}
