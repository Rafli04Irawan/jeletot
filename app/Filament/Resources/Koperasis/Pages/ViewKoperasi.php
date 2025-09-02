<?php

namespace App\Filament\Resources\Koperasis\Pages;

use App\Filament\Resources\Koperasis\KoperasiResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKoperasi extends ViewRecord
{
    protected static string $resource = KoperasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
