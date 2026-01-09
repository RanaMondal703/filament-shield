<?php

namespace App\Filament\Resources\StudentDetails\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('father_name'),
                TextInput::make('mother_name'),
                DatePicker::make('dob'),
                TextInput::make('roll_no'),
            ]);
    }
}
