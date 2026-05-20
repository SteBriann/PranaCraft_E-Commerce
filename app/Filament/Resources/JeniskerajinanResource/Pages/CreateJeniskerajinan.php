<?php

namespace App\Filament\Resources\JeniskerajinanResource\Pages;

use App\Filament\Resources\JeniskerajinanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateJeniskerajinan extends CreateRecord
{
    protected static string $resource = JeniskerajinanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
