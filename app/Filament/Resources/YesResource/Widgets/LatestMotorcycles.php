<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\MotorcycleResource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestMotorcycles extends BaseWidget
{
    protected static ?int $sort = 3; // Urutan widget

    protected int | string | array $columnSpan = 'full'; // Agar widget ini full width

    public function table(Table $table): Table
    {
        return $table
            ->query(MotorcycleResource::getEloquentQuery()->with('transaction')->latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('brand')->label('Merk'),
                
                // INI BARIS YANG DIPERBAIKI (TectColumn -> TextColumn)
                Tables\Columns\TextColumn::make('model'),

                Tables\Columns\TextColumn::make('cost_price')
                    ->label('Harga Beli (Modal)')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction.final_price')
                    ->label('Harga Jual')
                    ->money('IDR')
                    ->placeholder('Belum Terjual'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Ready' => 'success',
                        'Booked' => 'warning',
                        'Sold' => 'danger',
                    }),
            ]);
    }
}