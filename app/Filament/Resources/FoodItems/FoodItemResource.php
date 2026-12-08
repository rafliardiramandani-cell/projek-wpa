<?php

namespace App\Filament\Resources\FoodItems;

use App\Filament\Resources\FoodItems\Pages\CreateFoodItem;
use App\Filament\Resources\FoodItems\Pages\EditFoodItem;
use App\Filament\Resources\FoodItems\Pages\ListFoodItems;
use App\Filament\Resources\FoodItems\Schemas\FoodItemForm;
use App\Filament\Resources\FoodItems\Tables\FoodItemsTable;
use App\Models\FoodItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class FoodItemResource extends Resource
{
    protected static ?string $model = FoodItem::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cake';

    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Menu';

    protected static ?string $navigationLabel = 'Master Menu Makanan';

    protected static ?string $modelLabel = 'Makanan';

    protected static ?string $pluralModelLabel = 'Katalog Makanan';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return FoodItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FoodItemsTable::configure($table);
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
            'index' => ListFoodItems::route('/'),
            'create' => CreateFoodItem::route('/create'),
            'edit' => EditFoodItem::route('/{record}/edit'),
        ];
    }
}
