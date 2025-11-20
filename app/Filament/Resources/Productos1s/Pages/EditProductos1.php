<?php

namespace App\Filament\Resources\Productos1s\Pages;

use App\Filament\Resources\Productos1s\Productos1Resource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProductos1 extends EditRecord
{
    protected static string $resource = Productos1Resource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
