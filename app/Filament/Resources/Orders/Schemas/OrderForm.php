<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Nomor Pesanan')
                    ->disabled()
                    ->dehydrated(),

                Select::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'pending' => 'Menunggu Konfirmasi',
                        'confirmed' => 'Dikonfirmasi',
                        'cooking' => 'Sedang Dimasak',
                        'delivering' => 'Dalam Pengantaran',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->required(),

                TextInput::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->required(),

                TextInput::make('customer_phone')
                    ->label('Nomor WhatsApp / HP')
                    ->tel()
                    ->required(),

                TextInput::make('customer_email')
                    ->label('Email')
                    ->email(),

                Textarea::make('delivery_address')
                    ->label('Alamat Pengantaran')
                    ->required()
                    ->columnSpanFull(),

                DatePicker::make('delivery_date')
                    ->label('Tanggal Pengantaran')
                    ->required(),

                Select::make('delivery_time_slot')
                    ->label('Slot Jam Pengantaran')
                    ->options([
                        'Pagi (08:00 - 09:30)' => 'Pagi (08:00 - 09:30)',
                        'Siang (11:30 - 13:00)' => 'Siang (11:30 - 13:00)',
                        'Sore (16:30 - 18:00)' => 'Sore (16:30 - 18:00)',
                    ])
                    ->required(),

                Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cod' => 'Bayar di Tempat (COD)',
                        'qris' => 'QRIS',
                        'transfer_bank' => 'Transfer Bank',
                    ])
                    ->required(),

                TextInput::make('subtotal')
                    ->label('Subtotal')
                    ->numeric()
                    ->prefix('Rp ')
                    ->required(),

                TextInput::make('delivery_fee')
                    ->label('Ongkos Kirim')
                    ->numeric()
                    ->prefix('Rp ')
                    ->required(),

                TextInput::make('total_amount')
                    ->label('Total Bayar')
                    ->numeric()
                    ->prefix('Rp ')
                    ->required(),

                Textarea::make('customer_notes')
                    ->label('Catatan Pelanggan')
                    ->columnSpanFull(),
            ]);
    }
}
