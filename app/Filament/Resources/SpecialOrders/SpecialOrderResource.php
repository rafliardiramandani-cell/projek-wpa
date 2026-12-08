<?php

namespace App\Filament\Resources\SpecialOrders;

use App\Filament\Resources\SpecialOrders\Pages\CreateSpecialOrder;
use App\Filament\Resources\SpecialOrders\Pages\EditSpecialOrder;
use App\Filament\Resources\SpecialOrders\Pages\ListSpecialOrders;
use App\Filament\Resources\SpecialOrders\Schemas\SpecialOrderForm;
use App\Filament\Resources\SpecialOrders\Tables\SpecialOrdersTable;
use App\Models\SpecialOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class SpecialOrderResource extends Resource
{
    protected static ?string $model = SpecialOrder::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-sparkles';

    protected static string | UnitEnum | null $navigationGroup = 'Transaksi & Pesanan';

    protected static ?string $navigationLabel = 'Pesanan Khusus (Acara)';

    protected static ?string $modelLabel = 'Pesanan Khusus';

    protected static ?string $pluralModelLabel = 'Pesanan Khusus';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = SpecialOrder::where('status', 'pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return SpecialOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpecialOrdersTable::configure($table);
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
            'index' => ListSpecialOrders::route('/'),
            'create' => CreateSpecialOrder::route('/create'),
            'edit' => EditSpecialOrder::route('/{record}/edit'),
        ];
    }
}
