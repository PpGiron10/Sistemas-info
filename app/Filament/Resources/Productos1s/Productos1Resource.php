<?php

namespace App\Filament\Resources\Productos1s;

use App\Filament\Resources\Productos1s\Pages\CreateProductos1;
use App\Filament\Resources\Productos1s\Pages\EditProductos1;
use App\Filament\Resources\Productos1s\Pages\ListProductos1s;
use App\Filament\Resources\Productos1s\Pages\ViewProductos1;
use App\Filament\Resources\Productos1s\Schemas\Productos1Form;
use App\Filament\Resources\Productos1s\Schemas\Productos1Infolist;
use App\Filament\Resources\Productos1s\Tables\Productos1sTable;
use App\Models\Productos1;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class Productos1Resource extends Resource
{
    protected static ?string $model = Productos1::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Productos1';

    public static function form(Schema $schema): Schema
    {
        return Productos1Form::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return Productos1Infolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return Productos1sTable::configure($table);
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
            'index' => ListProductos1s::route('/'),
            'create' => CreateProductos1::route('/create'),
            'view' => ViewProductos1::route('/{record}'),
            'edit' => EditProductos1::route('/{record}/edit'),
        ];
    }
}
