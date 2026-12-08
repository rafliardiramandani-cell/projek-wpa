<?php

namespace App\Filament\Resources\DailyMenus\Pages;

use App\Filament\Resources\DailyMenus\DailyMenuResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDailyMenus extends ListRecords
{
    protected static string $resource = DailyMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
