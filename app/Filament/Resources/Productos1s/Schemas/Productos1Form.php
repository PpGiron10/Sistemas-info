<?php

namespace App\Filament\Resources\Productos1s\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;

class Productos1Form
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('precio')
                    ->required()
                    ->numeric(),
                FileUpload::make('foto')
                    ->required(),
                Toggle::make('estatus')
                    ->required(),
            ]);
    }
}
