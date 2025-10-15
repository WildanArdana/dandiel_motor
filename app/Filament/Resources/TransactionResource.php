<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Motorcycle;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Support\RawJs;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists; // <-- Ditambahkan
use Filament\Infolists\Infolist; // <-- Ditambahkan

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('motorcycle_id')
                    ->relationship('motorcycle', 'model')
                    ->options(Motorcycle::where('status', 'Ready')->pluck('model', 'id'))
                    ->searchable()
                    ->required()
                    ->live(),

                Forms\Components\Placeholder::make('harga_modal_info')
                    ->label('Harga Beli (Modal)')
                    ->content(function (Get $get): string {
                        $motor = Motorcycle::find($get('motorcycle_id'));
                        if ($motor) {
                            return 'Rp ' . number_format($motor->cost_price, 0, ',', '.');
                        }
                        return '-';
                    }),

                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->required()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->required()->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()->required()->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->required()->columnSpanFull(),
                    ]),

                Forms\Components\TextInput::make('final_price')
                    ->label('Harga Jual Final')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(','),

                Forms\Components\Select::make('payment_method')
                    ->options(['Cash' => 'Cash', 'Credit' => 'Credit'])
                    ->required(),
                Forms\Components\Hidden::make('user_id')->default(auth()->id()),
                Forms\Components\Hidden::make('transaction_code')->default('TRX-' . strtoupper(uniqid())),
                Forms\Components\Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_code')
                    ->label('Kode Transaksi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('motorcycle.model')
                    ->label('Motor'),
                Tables\Columns\TextColumn::make('final_price')
                    ->label('Harga Jual')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Admin'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // FUNGSI BARU DITAMBAHKAN DI SINI
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Transaksi')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('transaction_code')->label('Kode Transaksi'),
                        Infolists\Components\TextEntry::make('created_at')->label('Tanggal Transaksi')->date('d F Y'),
                        Infolists\Components\TextEntry::make('user.name')->label('Diproses oleh Admin'),
                    ]),
                Infolists\Components\Section::make('Detail Kendaraan')
                    ->columns(2)
                    ->schema([
                        Infolists\Components\TextEntry::make('motorcycle.brand')->label('Merk'),
                        Infolists\Components\TextEntry::make('motorcycle.model')->label('Model'),
                        Infolists\Components\TextEntry::make('motorcycle.year')->label('Tahun'),
                        Infolists\Components\TextEntry::make('motorcycle.vin')->label('Nomor Rangka'),
                        Infolists\Components\TextEntry::make('motorcycle.engine_number')->label('Nomor Mesin'),
                    ]),
                Infolists\Components\Section::make('Detail Pelanggan')
                    ->columns(2)
                    ->schema([
                        Infolists\Components\TextEntry::make('customer.name')->label('Nama'),
                        Infolists\Components\TextEntry::make('customer.phone')->label('No. Telepon'),
                        Infolists\Components\TextEntry::make('customer.address')->label('Alamat')->columnSpanFull(),
                    ]),
                Infolists\Components\Section::make('Rincian Keuangan')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('motorcycle.cost_price')
                            ->label('Harga Beli (Modal)')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('final_price')
                            ->label('Harga Jual')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('profit')
                            ->label('Keuntungan')
                            ->money('IDR')
                            ->color('success')
                            ->weight('bold')
                            ->state(function (Transaction $record): float {
                                return $record->final_price - $record->motorcycle->cost_price;
                            }),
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }    
}