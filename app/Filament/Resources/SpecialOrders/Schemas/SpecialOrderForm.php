<?php

namespace App\Filament\Resources\SpecialOrders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpecialOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('special_order_number')
                    ->label('No. Pesanan Khusus')
                    ->disabled()
                    ->dehydrated(),

                Select::make('status')
                    ->label('Status Permintaan')
                    ->options([
                        'pending' => 'Menunggu Review (Pending)',
                        'reviewed' => 'Sedang Ditinjau (Reviewed)',
                        'approved' => 'Disetujui (Approved)',
                        'rejected' => 'Ditolak (Rejected)',
                        'completed' => 'Selesai (Completed)',
                    ])
                    ->required(),

                Select::make('event_type')
                    ->label('Jenis Acara')
                    ->options([
                        'Katering Kantor / Rapat' => 'Katering Kantor / Rapat',
                        'Tumpengan & Syukuran' => 'Tumpengan & Syukuran',
                        'Pernikahan / Hajatan' => 'Pernikahan / Hajatan',
                        'Menu Diet / Khusus' => 'Menu Diet / Khusus',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->required(),

                TextInput::make('portion_count')
                    ->label('Jumlah Porsi / Pax')
                    ->numeric()
                    ->required(),

                DatePicker::make('event_date')
                    ->label('Tanggal Acara')
                    ->required(),

                TextInput::make('event_time')
                    ->label('Jam Pengantaran')
                    ->default('11:00')
                    ->required(),

                TextInput::make('budget_estimate')
                    ->label('Estimasi Budget Pelanggan')
                    ->numeric()
                    ->prefix('Rp '),

                TextInput::make('admin_price_quote')
                    ->label('Penawaran Harga Resmi dari Toko')
                    ->numeric()
                    ->prefix('Rp '),

                TextInput::make('customer_name')
                    ->label('Nama Pemesan / Instansi')
                    ->required(),

                TextInput::make('customer_phone')
                    ->label('No. WhatsApp Pemesan')
                    ->tel()
                    ->required(),

                TextInput::make('customer_email')
                    ->label('Email Pemesan')
                    ->email(),

                Textarea::make('delivery_address')
                    ->label('Alamat Lengkap Lokasi Acara')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('menu_request')
                    ->label('Rincian Menu yang Diminta')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('dietary_notes')
                    ->label('Pantangan Alergi / Catatan Diet')
                    ->columnSpanFull(),

                Textarea::make('additional_notes')
                    ->label('Catatan Tambahan Pelanggan')
                    ->columnSpanFull(),

                Textarea::make('admin_response')
                    ->label('Catatan Balasan Admin untuk Pelanggan')
                    ->placeholder('Tuliskan respon, konfirmasi ketersediaan, atau catatan penawaran harga...')
                    ->columnSpanFull(),
            ]);
    }
}
