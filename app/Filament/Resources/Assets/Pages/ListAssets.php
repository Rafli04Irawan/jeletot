<?php

namespace App\Filament\Resources\Assets\Pages;

use App\Filament\Resources\Assets\AssetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAssets extends ListRecords
{
    protected static string $resource = AssetResource::class;

    public function getHeaderActions(): array
    {
        $isArsip = request()->boolean('arsip');

        // Kalau mode arsip, jangan tampilkan Create
        if ($isArsip) {
            return [];
        }

        return [
            Actions\CreateAction::make(),
        ];
    }
}