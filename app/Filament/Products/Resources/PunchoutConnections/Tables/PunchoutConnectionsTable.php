<?php

namespace App\Filament\Products\Resources\PunchoutConnections\Tables;

use App\Enums\CoupaEnvironment;
use App\Models\PunchoutConnection;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PunchoutConnectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->square(),
                TextColumn::make('name')
                    ->label('Nama koneksi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('environment')
                    ->badge()
                    ->color(fn (CoupaEnvironment $state): string => match ($state) {
                        CoupaEnvironment::Production => 'success',
                        CoupaEnvironment::Test => 'gray',
                    }),
                TextColumn::make('buyer_identity')
                    ->label('Buyer')
                    ->description(fn (PunchoutConnection $record): string => $record->buyer_domain)
                    ->searchable(),
                TextColumn::make('supplier_identity')
                    ->label('Supplier')
                    ->description(fn (PunchoutConnection $record): string => $record->supplier_domain)
                    ->searchable(),
                TextColumn::make('coupa_base_url')
                    ->label('Coupa URL')
                    ->icon('heroicon-m-globe-alt')
                    ->url(fn (PunchoutConnection $record): ?string => $record->coupa_base_url)
                    ->openUrlInNewTab()
                    ->limit(40)
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('sessions_count')
                    ->label('Sesi')
                    ->counts('sessions')
                    ->numeric()
                    ->alignCenter()
                    ->toggleable(),
                TextColumn::make('last_used_at')
                    ->label('Terakhir dipakai')
                    ->dateTime('d M Y H:i')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('environment')
                    ->label('Environment')
                    ->options(CoupaEnvironment::class),
                TernaryFilter::make('is_active')
                    ->label('Status aktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name');
    }
}
