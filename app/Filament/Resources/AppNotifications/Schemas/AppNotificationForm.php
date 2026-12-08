<?php

namespace App\Filament\Resources\AppNotifications\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AppNotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name'),
                TextInput::make('type')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('action_url')
                    ->url(),
                Select::make('order_id')
                    ->relationship('order', 'id'),
                Select::make('special_order_id')
                    ->relationship('specialOrder', 'id'),
                Toggle::make('is_read')
                    ->required(),
            ]);
    }
}
