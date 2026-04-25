<?php

namespace App\Filament\Admin\Resources\Barangs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('kode_barang')
                ->label('ID Barang')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('nama_barang')
                ->label('Nama Barang')
                ->required(),

            Forms\Components\Textarea::make('deskripsi_barang')
                ->label('Deskripsi Barang')
                ->nullable()
                ->columnSpanFull(),

            Forms\Components\TextInput::make('harga_barang')
                ->label('Harga')
                ->numeric()
                ->required()
                ->prefix('Rp'),
        ]);
    }
}