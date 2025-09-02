<?php

namespace App\Filament\Resources\Tunjangans\Pages;

use App\Filament\Resources\Tunjangans\TunjanganResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTunjangan extends ViewRecord
{
    protected static string $resource = TunjanganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
