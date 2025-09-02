<?php

namespace App\Filament\Resources\Koperasis\Pages;


use App\Filament\Resources\Koperasis\KoperasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKoperasis extends ListRecords
{
    protected static string $resource = KoperasiResource::class;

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