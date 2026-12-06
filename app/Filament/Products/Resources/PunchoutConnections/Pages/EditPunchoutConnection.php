<?php

namespace App\Filament\Products\Resources\PunchoutConnections\Pages;

use App\Filament\Products\Resources\PunchoutConnections\PunchoutConnectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPunchoutConnection extends EditRecord
{
    protected static string $resource = PunchoutConnectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
