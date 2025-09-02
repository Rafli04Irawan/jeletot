<?php

namespace App\Filament\Resources\Tunjangans\Pages;


use App\Filament\Resources\Tunjangans\TunjanganResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTunjangans extends ListRecords
{
    protected static string $resource = TunjanganResource::class;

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