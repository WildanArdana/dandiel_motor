<?php

namespace App\Filament\Resources\MotorcycleResource\Pages;

use App\Filament\Resources\MotorcycleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMotorcycle extends CreateRecord
{
    protected static string $resource = MotorcycleResource::class;

    // TAMBAHKAN FUNGSI DI BAWAH INI
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}