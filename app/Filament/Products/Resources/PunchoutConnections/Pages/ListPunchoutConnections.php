<?php

namespace App\Filament\Products\Resources\PunchoutConnections\Pages;

use App\Filament\Products\Resources\PunchoutConnections\PunchoutConnectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPunchoutConnections extends ListRecords
{
    protected static string $resource = PunchoutConnectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
