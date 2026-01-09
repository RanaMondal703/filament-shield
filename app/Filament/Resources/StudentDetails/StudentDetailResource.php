<?php

namespace App\Filament\Resources\StudentDetails;

use App\Filament\Resources\StudentDetails\Pages\CreateStudentDetail;
use App\Filament\Resources\StudentDetails\Pages\EditStudentDetail;
use App\Filament\Resources\StudentDetails\Pages\ListStudentDetails;
use App\Filament\Resources\StudentDetails\Schemas\StudentDetailForm;
use App\Filament\Resources\StudentDetails\Tables\StudentDetailsTable;
use App\Models\StudentDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudentDetailResource extends Resource
{
    protected static bool $shouldRegisterNavigation = false;
    
    protected static ?string $model = StudentDetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return StudentDetailForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentDetailsTable::configure($table);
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
            'index' => ListStudentDetails::route('/'),
            'create' => CreateStudentDetail::route('/create'),
            'edit' => EditStudentDetail::route('/{record}/edit'),
        ];
    }
}
