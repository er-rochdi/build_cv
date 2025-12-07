<?php

namespace App\Filament\Resources\Templates\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class TemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('view_path')
                    ->required()
                    ->maxLength(255),
                TextInput::make('thumbnail_url')
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
