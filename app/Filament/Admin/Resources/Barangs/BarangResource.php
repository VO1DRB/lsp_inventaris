<?php

namespace App\Filament\Admin\Resources\Barangs;

use App\Filament\Admin\Resources\Barangs\Pages\CreateBarang;
use App\Filament\Admin\Resources\Barangs\Pages\EditBarang;
use App\Filament\Admin\Resources\Barangs\Pages\ListBarangs;
use App\Filament\Admin\Resources\Barangs\Schemas\BarangForm;
use App\Filament\Admin\Resources\Barangs\Tables\BarangsTable;
use App\Models\Barang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Actions\Action;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = '\\';

    public static function form(Schema $schema): Schema
    {
        return BarangForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_barang')
                    ->label('ID Barang')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_barang'),

                Tables\Columns\TextColumn::make('deskripsi_barang')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('harga_barang')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->since()
                    ->dateTime(),

                Tables\Columns\TextColumn::make('pdf')
                ->label('Export')
                ->formatStateUsing(fn ($record) => 'Download')
                ->url(fn ($record) => route('barang.pdf', $record->id))
                ->openUrlInNewTab(),
            ]);
            // ->recordActions([x 
            //     \Filament\Tables\Actions\Action::make('export_pdf')
            //         ->label('PDF')
            //         ->icon('heroicon-o-document-arrow-down')
            //         ->color('success')
            //         ->action(function ($record) {
            //             $pdf = Pdf::loadView('pdf.barang', [
            //                 'barang' => $record,
            //             ]);

            //             return response()->streamDownload(
            //                 fn () => print($pdf->output()),
            //                 'barang-' . $record->kode_barang . '.pdf'
            //             );
            //         }),
            // ]);
    }
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBarangs::route('/'),
            'create' => CreateBarang::route('/create'),
            'edit' => EditBarang::route('/{record}/edit'),
        ];
    }
}
