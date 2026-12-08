<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Nomor Pesanan')
                    ->default(fn () => 'ORD-' . strtoupper(Str::random(6)))
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Select::make('status')
                    ->label('Status Pesanan (ACC / Proses)')
                    ->options([
                        'pending' => 'Menunggu Konfirmasi',
                        'confirmed' => 'Dikonfirmasi (ACC)',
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

                // Menampilkan daftar makanan yang dipesan pelanggan
                Repeater::make('items')
                    ->relationship('items')
                    ->label('Daftar Menu yang Dipesan')
                    ->schema([
                        TextInput::make('food_name')
                            ->label('Nama Menu')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('quantity')
                            ->label('Jumlah (Porsi)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->numeric()
                            ->prefix('Rp ')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()
                            ->prefix('Rp ')
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->columns(4)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),

                DatePicker::make('delivery_date')
                    ->label('Tanggal Pengantaran')
                    ->required(),

                Select::make('delivery_time_slot')
                    ->label('Slot Jam Pengantaran')
                    ->options(array_combine(Order::DELIVERY_TIME_SLOTS, Order::DELIVERY_TIME_SLOTS))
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