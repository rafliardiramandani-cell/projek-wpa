<?php

namespace App\Filament\Resources\DailyMenus\Tables;

use App\Models\DailyMenu;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DailyMenusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('foodItem.name')
                    ->label('Makanan')
                    ->description(fn (DailyMenu $record): string => $record->foodItem?->category?->name ?? '')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('day_of_week')
                    ->label('Hari')
                    ->formatStateUsing(fn (string $state): string => DailyMenu::getDayNameInIndonesian($state))
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('badge_label')
                    ->label('Badge')
                    ->badge()
                    ->color('warning')
                    ->searchable(),

                TextColumn::make('quota')
                    ->label('Kuota')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('ordered_count')
                    ->label('Terjual')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('remaining_quota')
                    ->label('Sisa Porsi')
                    ->state(fn (DailyMenu $record): int => $record->remaining_quota)
                    ->badge()
                    ->color(fn (int $state): string => $state <= 5 ? 'danger' : 'success'),

                ToggleColumn::make('is_available')
                    ->label('Tersedia'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('day_of_week')
                    ->label('Filter Hari')
                    ->options([
                        'monday' => 'Senin',
                        'tuesday' => 'Selasa',
                        'wednesday' => 'Rabu',
                        'thursday' => 'Kamis',
                        'friday' => 'Jumat',
                        'saturday' => 'Sabtu',
                        'sunday' => 'Minggu',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
