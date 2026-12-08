<?php

namespace App\Filament\Resources\SpecialOrders\Pages;

use App\Filament\Resources\SpecialOrders\SpecialOrderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSpecialOrder extends EditRecord
{
    protected static string $resource = SpecialOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
