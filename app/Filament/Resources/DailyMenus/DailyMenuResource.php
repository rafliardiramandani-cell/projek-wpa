<?php

namespace App\Filament\Resources\DailyMenus;

use App\Filament\Resources\DailyMenus\Pages\CreateDailyMenu;
use App\Filament\Resources\DailyMenus\Pages\EditDailyMenu;
use App\Filament\Resources\DailyMenus\Pages\ListDailyMenus;
use App\Filament\Resources\DailyMenus\Schemas\DailyMenuForm;
use App\Filament\Resources\DailyMenus\Tables\DailyMenusTable;
use App\Models\DailyMenu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class DailyMenuResource extends Resource
{
    protected static ?string $model = DailyMenu::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Menu';

    protected static ?string $navigationLabel = 'Atur Menu Per Hari';

    protected static ?string $modelLabel = 'Menu Harian';

    protected static ?string $pluralModelLabel = 'Jadwal Menu Harian';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return DailyMenuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DailyMenusTable::configure($table);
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
            'index' => ListDailyMenus::route('/'),
            'create' => CreateDailyMenu::route('/create'),
            'edit' => EditDailyMenu::route('/{record}/edit'),
        ];
    }
}
