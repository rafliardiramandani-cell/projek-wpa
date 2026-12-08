<?php

namespace App\Filament\Resources\DailyMenus\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DailyMenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('food_item_id')
                    ->label('Pilihan Menu Makanan')
                    ->relationship('foodItem', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('day_of_week')
                    ->label('Hari Penjualan')
                    ->options([
                        'monday' => 'Senin',
                        'tuesday' => 'Selasa',
                        'wednesday' => 'Rabu',
                        'thursday' => 'Kamis',
                        'friday' => 'Jumat',
                        'saturday' => 'Sabtu',
                        'sunday' => 'Minggu',
                    ])
                    ->required(),

                DatePicker::make('specific_date')
                    ->label('Tanggal Tertentu (Opsional / Override)'),

                TextInput::make('quota')
                    ->label('Kuota Porsi')
                    ->numeric()
                    ->default(40)
                    ->minValue(1)
                    ->required(),

                TextInput::make('ordered_count')
                    ->label('Jumlah Terjual')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('badge_label')
                    ->label('Badge Promosi (Opsional)')
                    ->placeholder('Contoh: Spesial Hari Ini, Promo Jumat, Favorit'),

                Toggle::make('is_available')
                    ->label('Aktif Dijual Hari Ini')
                    ->default(true)
                    ->required(),
            ]);
    }
}
