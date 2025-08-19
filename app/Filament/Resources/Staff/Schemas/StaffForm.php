<?php

namespace App\Filament\Resources\Staff\Schemas;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Staff Name')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('avatar')
                    ->label('User Avatar (Optional)')
                    ->disk('public') // Store images in the 'public' disk
                    ->directory('avatars') // Save them to a specific directory
                    ->image()
                    ->nullable(),
            ]);
    }
}
