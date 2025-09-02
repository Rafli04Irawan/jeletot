<?php

namespace App\Filament\Resources\Koperasis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class KoperasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->numeric(),

                TextInput::make('nama')
                    ->label('Nama')
                    ->required(),

                TextInput::make('keperluan')
                    ->label('Keperluan')
                    ->required(),

                // Ganti field cabang jadi relasi ke model Cabang
                Select::make('id_cabang')
                    ->label('Cabang')
                    ->relationship('cabang', 'nama') // ambil nama cabang dari model Cabang
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('pinjaman')
                    ->label('Pinjaman')
                    ->required()
                    ->numeric(),

                TextInput::make('simpanan')
                    ->label('Simpanan')
                    ->required()
                    ->numeric(),

                TextInput::make('lama_angsuran')
                    ->label('Lama Angsuran (bulan)')
                    ->required()
                    ->numeric(),

                TextInput::make('angsuran_pokok')
                    ->label('Angsuran Pokok')
                    ->required()
                    ->numeric(),

                TextInput::make('potongan')
                    ->label('Potongan')
                    ->required()
                    ->numeric(),

                TextInput::make('rekening')
                    ->label('No. Rekening')
                    ->required()
                    ->numeric(),

                TextInput::make('nama_rek')
                    ->label('Nama Rekening')
                    ->required(),
            ]);
    }
}
