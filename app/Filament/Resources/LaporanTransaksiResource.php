<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaporanTransaksiResource\Pages;
use App\Models\Transaksi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LaporanTransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static ?string $navigationLabel = 'Laporan Transaksi';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getModelLabel(): string
    {
        return 'Laporan Transaksi';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Laporan Transaksi';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            //
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tgl_transaksi')->label('Tanggal')->date(),
                Tables\Columns\TextColumn::make('pelanggan.nama_pelanggan')->label('Pelanggan'),
                Tables\Columns\TextColumn::make('layanan.nama_layanan')->label('Layanan'),
                Tables\Columns\TextColumn::make('harga_layanan')->money('IDR', true),
                Tables\Columns\TextColumn::make('berat')->suffix(' kg'),
                Tables\Columns\TextColumn::make('total')->label('Total Harga')->money('IDR', true),
                Tables\Columns\TextColumn::make('bayar')->label('Bayar')->money('IDR', true),
                Tables\Columns\TextColumn::make('kembalian')->label('Kembalian')->money('IDR', true),
                Tables\Columns\TextColumn::make('status')->label('Status')
                    ->colors([
                        'warning' => 'Proses',
                        'success' => 'Selesai',
                        'primary' => 'Diambil',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_selesai')->label('Selesai')->date(),
            ])
            ->filters([
                
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    Tables\Actions\Action::make('Cetak')
                        ->label('Cetak')
                        ->icon('heroicon-o-printer')
                        ->url(fn () => route('laporan.cetak', ['tableFilters' => request('tableFilters'),]))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('PDF')
                        ->label('Download PDF')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->url(fn () => route('laporan.pdf', [
    'tableFilters' => request('tableFilters'),
]))

                        

                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLaporanTransaksis::route('/'),
        ];
    }
}
