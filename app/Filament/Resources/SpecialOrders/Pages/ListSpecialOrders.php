<?php

namespace App\Filament\Resources\SpecialOrders\Pages;

use App\Filament\Resources\SpecialOrders\SpecialOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpecialOrders extends ListRecords
{
    protected static string $resource = SpecialOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
