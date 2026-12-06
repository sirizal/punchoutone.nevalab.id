<?php

namespace App\Filament\Products\Resources\PunchoutConnections;

use App\Filament\Products\Resources\PunchoutConnections\Pages\CreatePunchoutConnection;
use App\Filament\Products\Resources\PunchoutConnections\Pages\EditPunchoutConnection;
use App\Filament\Products\Resources\PunchoutConnections\Pages\ListPunchoutConnections;
use App\Filament\Products\Resources\PunchoutConnections\Schemas\PunchoutConnectionForm;
use App\Filament\Products\Resources\PunchoutConnections\Tables\PunchoutConnectionsTable;
use App\Models\PunchoutConnection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PunchoutConnectionResource extends Resource
{
    protected static ?string $model = PunchoutConnection::class;

    protected static UnitEnum|string|null $navigationGroup = 'Coupa';

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Koneksi Coupa';

    protected static ?string $pluralModelLabel = 'Koneksi Coupa';

    public static function form(Schema $schema): Schema
    {
        return PunchoutConnectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PunchoutConnectionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPunchoutConnections::route('/'),
            'create' => CreatePunchoutConnection::route('/create'),
            'edit' => EditPunchoutConnection::route('/{record}/edit'),
        ];
    }
}
