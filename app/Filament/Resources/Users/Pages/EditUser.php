<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * Mutate the form data before it is filled into the form.
     * Remove password from data so it doesn't show in the form.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Remove password from form data when editing
        unset($data['password']);
        
        return $data;
    }

    /**
     * Mutate the form data before it is saved.
     * Remove password if it's empty (user didn't change it).
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // If password is empty, don't update it
        if (empty($data['password'])) {
            unset($data['password']);
        }
        
        return $data;
    }
}
