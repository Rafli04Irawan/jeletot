<?php

namespace App\Filament\Resources\Assets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Mengganti TextInput dengan Select untuk relasi
                Select::make('id_cabang')
                    ->label('Cabang') // Memberi label yang lebih ramah pengguna
                    ->relationship('cabang', 'nama') // Mengambil data dari relasi 'cabang' dan menampilkan kolom 'nama'
                    ->searchable() // Memungkinkan pencarian
                    ->preload()    // Memuat opsi saat halaman dimuat
                    ->required(),

                TextInput::make('inventaris')
                    ->required()
                    ->maxLength(255),

                // Menggunakan DatePicker untuk kolom tanggal
                DatePicker::make('tanggal_dibutuhkan')
                    ->required(),
            ]);
    }
}
