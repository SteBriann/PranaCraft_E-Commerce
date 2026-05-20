<?php

namespace App\Filament\Resources\JeniskerajinanResource\Pages;

use App\Filament\Resources\JeniskerajinanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJeniskerajinans extends ListRecords
{
    protected static string $resource = JeniskerajinanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
