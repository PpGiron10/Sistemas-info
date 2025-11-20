<?php

namespace App\Filament\Resources\Productos1s\Pages;

use App\Filament\Resources\Productos1s\Productos1Resource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductos1s extends ListRecords
{
    protected static string $resource = Productos1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
