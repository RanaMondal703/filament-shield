<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Role;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                TextInput::make('password')
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof \App\Filament\Resources\Users\Pages\CreateUser)
                    ->dehydrated(fn ($state) => filled($state))
                    ->visible(fn ($livewire) => $livewire instanceof \App\Filament\Resources\Users\Pages\CreateUser || $livewire instanceof \App\Filament\Resources\Users\Pages\EditUser)
                    ->helperText(fn ($livewire) => $livewire instanceof \App\Filament\Resources\Users\Pages\EditUser ? 'Leave blank to keep current password' : null)
                    ->minLength(8)
                    ->maxLength(255),
            ]);
    }
}
