<?php

namespace App\Filament\Resources\JeniskerajinanResource\Pages;

use App\Filament\Resources\JeniskerajinanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJeniskerajinan extends EditRecord
{
    protected static string $resource = JeniskerajinanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
