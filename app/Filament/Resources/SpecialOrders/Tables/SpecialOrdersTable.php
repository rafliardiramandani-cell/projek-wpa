<?php

namespace App\Filament\Resources\SpecialOrders\Tables;

use App\Models\SpecialOrder;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SpecialOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('special_order_number')
                    ->label('No. SPO')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('event_type')
                    ->label('Jenis Acara')
                    ->badge()
                    ->color('warning')
                    ->searchable(),

                TextColumn::make('customer_name')
                    ->label('Pemesan')
                    ->description(fn (SpecialOrder $record): string => $record->customer_phone)
                    ->searchable(),

                TextColumn::make('portion_count')
                    ->label('Porsi (Pax)')
                    ->suffix(' Porsi')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('event_date')
                    ->label('Tgl Acara')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('admin_price_quote')
                    ->label('Penawaran Toko')
                    ->money('IDR', locale: 'id')
                    ->placeholder('Belum Ada Penawaran')
                    ->sortable(),

                SelectColumn::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu Review',
                        'reviewed' => 'Sedang Ditinjau',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        'completed' => 'Selesai',
                    ]),

                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Permintaan')
                    ->options([
                        'pending' => 'Menunggu Review',
                        'reviewed' => 'Sedang Ditinjau',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        'completed' => 'Selesai',
                    ]),
                SelectFilter::make('event_type')
                    ->label('Jenis Acara')
                    ->options([
                        'Katering Kantor / Rapat' => 'Katering Kantor / Rapat',
                        'Tumpengan & Syukuran' => 'Tumpengan & Syukuran',
                        'Pernikahan / Hajatan' => 'Pernikahan / Hajatan',
                        'Menu Diet / Khusus' => 'Menu Diet / Khusus',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
