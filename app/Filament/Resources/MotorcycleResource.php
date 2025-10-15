<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MotorcycleResource\Pages;
use App\Models\Motorcycle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\RawJs;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists; // <-- Tambahan untuk Infolist
use Filament\Infolists\Infolist; // <-- Tambahan untuk Infolist

class MotorcycleResource extends Resource
{
    protected static ?string $model = Motorcycle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('gallery')
                    ->label('Galeri Gambar')
                    ->multiple()
                    ->reorderable()
                    ->image()
                    ->directory('motorcycles')
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('brand')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('model')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('year')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('vin')
                    ->label('Nomor Rangka (VIN)')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('engine_number')
                    ->label('Nomor Mesin')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('cost_price')
                    ->label('Harga Beli (Modal)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(','),
                
                Forms\Components\Select::make('status')
                    ->options([
                        'Ready' => 'Ready',
                        'Booked' => 'Booked',
                        'Sold' => 'Sold',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gallery')
                    ->label('Gambar')
                    ->stacked()
                    ->limit(3)
                    ->circular(),

                Tables\Columns\TextColumn::make('brand')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('model')->searchable(),
                Tables\Columns\TextColumn::make('year')->sortable(),
                Tables\Columns\TextColumn::make('cost_price')
                    ->label('Harga Beli (Modal)')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Ready' => 'success',
                        'Booked' => 'warning',
                        'Sold' => 'danger',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // <-- Tombol View ditambahkan di sini
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // FUNGSI INFOLIST BARU DITAMBAHKAN DI SINI
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Galeri Gambar')
                    ->schema([
                        // Komponen ini akan menampilkan semua gambar dari galeri
                        Infolists\Components\ImageEntry::make('gallery')
                            ->hiddenLabel()
                            ->width('100%')
                            ->height('auto')
                            ->extraImgAttributes(['loading' => 'lazy']),
                    ]),
                Infolists\Components\Section::make('Informasi Kendaraan')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('brand')->label('Merk'),
                        Infolists\Components\TextEntry::make('model')->label('Model'),
                        Infolists\Components\TextEntry::make('year')->label('Tahun'),
                        Infolists\Components\TextEntry::make('vin')->label('Nomor Rangka (VIN)'),
                        Infolists\Components\TextEntry::make('engine_number')->label('Nomor Mesin'),
                        Infolists\Components\TextEntry::make('cost_price')
                            ->label('Harga Beli (Modal)')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Ready' => 'success',
                                'Booked' => 'warning',
                                'Sold' => 'danger',
                            }),
                    ]),
                Infolists\Components\Section::make('Deskripsi')
                    ->schema([
                        Infolists\Components\TextEntry::make('description')->hiddenLabel(),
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
            'index' => Pages\ListMotorcycles::route('/'),
            'create' => Pages\CreateMotorcycle::route('/create'),
            'edit' => Pages\EditMotorcycle::route('/{record}/edit'),
        ];
    }
}