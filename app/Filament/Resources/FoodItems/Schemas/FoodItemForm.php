<?php

namespace App\Filament\Resources\FoodItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FoodItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('name')
                    ->label('Nama Makanan')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                    ->label('Slug URL')
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('price')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->prefix('Rp '),

                TextInput::make('portion_info')
                    ->label('Info Porsi')
                    ->default('1 Porsi / Kotak')
                    ->required(),

                TextInput::make('image_url')
                    ->label('URL Gambar / Foto')
                    ->placeholder('https://images.unsplash.com/...'),

                Textarea::make('description')
                    ->label('Deskripsi Masakan')
                    ->required()
                    ->columnSpanFull(),

                Toggle::make('is_signature')
                    ->label('Menu Signature / Andalan')
                    ->default(false),

                Toggle::make('is_spicy')
                    ->label('Rasa Pedas')
                    ->default(false),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true),
            ]);
    }
}
