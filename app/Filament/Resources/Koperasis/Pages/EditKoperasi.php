<?php

namespace App\Filament\Resources\Koperasis\Pages;

use App\Filament\Resources\Koperasis\KoperasiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditKoperasi extends EditRecord
{
    protected static string $resource = KoperasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
