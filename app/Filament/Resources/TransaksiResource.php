<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransaksiResource\Pages;
use App\Filament\Resources\TransaksiResource\RelationManagers;
use App\Models\Transaksi;
use App\Models\Layanan;
use App\Models\Pelanggan;
use Filament\Forms\Components\Repeater;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\DatePicker::make('tgl_transaksi')
                ->required(),

            Forms\Components\Select::make('id_pelanggan')
                ->label('Nama Pelanggan')
                ->options(Pelanggan::all()->pluck('nama_pelanggan', 'id_pelanggan')->toArray())
                ->searchable()
                ->required(),

            Forms\Components\Select::make('id_layanan')
                ->label('Nama Layanan')
                ->options(Layanan::all()->pluck('nama_layanan', 'id_layanan')->toArray())
                ->reactive()
                ->afterStateUpdated(fn ($state, callable $set) =>
                    $set('harga_layanan', Layanan::find($state)?->harga_layanan ?? 0)
                )
                ->required(),

            Forms\Components\TextInput::make('harga_layanan')
                ->label('Harga per Kg')
                ->disabled()
                ->required()
                ->numeric()
                ->reactive()
                ->dehydrated()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $set('total_harga', $state * $get('berat'));
                    $set('kembalian', max(0, ($get('bayar') ?? 0) - ($state * $get('berat'))));
                }),

            Forms\Components\TextInput::make('berat')
                ->required()
                ->numeric()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $set('total_harga', $get('harga_layanan') * $state);
                    $set('kembalian', max(0, ($get('bayar') ?? 0) - ($get('harga_layanan') * $state)));
                }),

            Forms\Components\TextInput::make('total_harga')
                ->label('Total Harga')
                ->prefix('Rp')
                ->required()
                ->numeric()
                ->reactive()
                ->afterStateHydrated(function ($set, $state, $get) {
                    $set('total_harga', $get('harga_layanan') * $get('berat'));
                }),

            Forms\Components\TextInput::make('bayar')
                ->label('Uang Dibayar')
                ->numeric()
                ->prefix('Rp')
                ->required()
                ->reactive()
                ->rules([
                    function (\Filament\Forms\Get $get) {
                        return function ($attribute, $value, $fail) use ($get) {
                            $total = $get('total_harga') ?? 0;
                            if ($value < $total) {
                                $fail("Bayar tidak boleh kurang dari total: Rp " . number_format($total, 0, ',', '.'));
                            }
                        };
                    },
                ])
                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                    $set('kembalian', max(0, $state - $get('total_harga')));
                }),

            Forms\Components\TextInput::make('kembalian')
                ->label('Kembalian')
                ->prefix('Rp')
                ->required()
                ->numeric()
                ->reactive()
                ->afterStateHydrated(function ($set, $state, $get) {
                    $set('kembalian', max(0, ($get('bayar') ?? 0) - ($get('total_harga') ?? 0)));
                }),
            
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'Proses' => 'Proses',
                    'Selesai' => 'Selesai',
                    'Diambil' => 'Diambil',
                ])
                ->default('Proses')
                ->required(),

            Forms\Components\DatePicker::make('tgl_selesai')
                ->required(),
            
            
        ]);
}



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tgl_transaksi')
                ->label('Tanggal')
                ->date()
                ->sortable(),

            Tables\Columns\TextColumn::make('pelanggan.nama_pelanggan')  // pakai relasi
                ->label('Pelanggan')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('layanan.nama_layanan')     // pakai relasi
                ->label('Layanan')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('harga_layanan')
                ->numeric()
                ->sortable(),

            Tables\Columns\TextColumn::make('berat')
                ->numeric()
                ->sortable(),
            
            Tables\Columns\TextColumn::make('total_harga')
                ->label('Total Harga')
                ->money('IDR', true)
                ->getStateUsing(fn ($record) => $record->total), // karena accessor

            Tables\Columns\TextColumn::make('bayar')
                ->money('IDR', true),

            Tables\Columns\TextColumn::make('kembalian')
                ->money('IDR', true)
                ->getStateUsing(fn ($record) => $record->kembalian),

            Tables\Columns\TextColumn::make('status')
                ->colors([
                    'warning' => 'Proses',
                    'success' => 'Selesai',
                    'primary' => 'Diambil',
                ])
                ->sortable(),


            Tables\Columns\TextColumn::make('tgl_selesai')
                ->date()
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            Tables\Columns\TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    Tables\Actions\BulkAction::make('cetakStruk')
                        ->label('Cetak Struk')
                        ->icon('heroicon-o-printer')
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $ids = $records->modelKeys(); // Ambil PK dengan benar
                                if (count($ids) === 1) {
                                    return redirect('/struk/' . $ids[0]);
                                } else {
                                $query = http_build_query(['ids' => $ids]);
                                return redirect('/cetak-struk?' . $query);
                            }
                        })
                        ->color('primary')
                        ->requiresConfirmation()
                        ->modalHeading('Konfirmasi Cetak Struk')
                        ->modalSubheading('Apakah Anda yakin ingin mencetak struk untuk transaksi terpilih?')
                        ->modalButton('Ya, Cetak')
                        
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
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
            'index' => Pages\ListTransaksis::route('/'),
            //'create' => Pages\CreateTransaksi::route('/create'),
            'edit' => Pages\EditTransaksi::route('/{record}/edit'),
        ];
    }
}
