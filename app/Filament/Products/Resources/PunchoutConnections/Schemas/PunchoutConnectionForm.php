<?php

namespace App\Filament\Products\Resources\PunchoutConnections\Schemas;

use App\Enums\CoupaEnvironment;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PunchoutConnectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas koneksi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama koneksi')
                            ->required()
                            ->maxLength(255),
                        Select::make('environment')
                            ->options(CoupaEnvironment::class)
                            ->default(CoupaEnvironment::Test->value)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),
                Section::make('Kredensial cXML')
                    ->description('Nilai ini harus sama dengan yang dikonfigurasi pada supplier site Coupa.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('buyer_identity')
                            ->label('Buyer identity')
                            ->helperText('Coupa mengirim kode pembeli ini pada attribute domain.')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('buyer_domain')
                            ->label('Buyer domain')
                            ->default('DUNS')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('supplier_identity')
                            ->label('Supplier identity')
                            ->helperText('Coupa mengirim kode supplier ini pada attribute domain.')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('supplier_domain')
                            ->label('Supplier domain')
                            ->default('DUNS')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('shared_secret')
                            ->label('Shared secret')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->helperText('Kosongkan saat mengedit jika tidak ingin mengubah secret.')
                            ->columnSpanFull(),
                    ]),
                Section::make('Endpoint dan branding')
                    ->columns(2)
                    ->schema([
                        TextInput::make('coupa_base_url')
                            ->label('Coupa base URL')
                            ->url()
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TagsInput::make('allowed_return_hosts')
                            ->label('Host BrowserFormPost yang diizinkan')
                            ->placeholder('*.coupahost.com')
                            ->helperText('Pola host yang boleh menerima PunchOutOrderMessage.')
                            ->columnSpanFull(),
                        FileUpload::make('logo_path')
                            ->label('Logo PunchOut')
                            ->disk('public')
                            ->image()
                            ->imageEditor()
                            ->directory('coupa/logos')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
