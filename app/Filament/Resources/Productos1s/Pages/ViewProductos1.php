<?php

namespace App\Filament\Resources\Productos1s\Pages;

use App\Filament\Resources\Productos1s\Productos1Resource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProductos1 extends ViewRecord
{
    protected static string $resource = Productos1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
