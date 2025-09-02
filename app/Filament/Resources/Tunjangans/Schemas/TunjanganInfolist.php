<?php

namespace App\Filament\Resources\Tunjangans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TunjanganInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('nik'),
                TextEntry::make('no_rekening')
                    ->numeric(),
                TextEntry::make('nama_rekening'),
                TextEntry::make('jenis'),
                TextEntry::make('keterangan'),
                TextEntry::make('nominal')
                    ->numeric(),
            ]);
    }
}
