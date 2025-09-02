<?php

namespace App\Filament\Resources\Koperasis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class KoperasiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nik')
                    ->numeric(),
                TextEntry::make('nama'),
                TextEntry::make('keperluan'),
                TextEntry::make('cabang'),
                TextEntry::make('pinjaman')
                    ->numeric(),
                TextEntry::make('simpanan')
                    ->numeric(),
                TextEntry::make('lama_angsuran')
                    ->numeric(),
                TextEntry::make('angsuran_pokok')
                    ->numeric(),
                TextEntry::make('potongan')
                    ->numeric(),
                TextEntry::make('rekening')
                    ->numeric(),
                TextEntry::make('nama_rek'),
            ]);
    }
}
