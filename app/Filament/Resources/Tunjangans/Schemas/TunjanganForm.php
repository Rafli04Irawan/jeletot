<?php

namespace App\Filament\Resources\Tunjangans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TunjanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('nik')
                    ->label('NIK')
                    ->required(),
                TextInput::make('no_rekening')
                    ->required()
                    ->numeric(),
                TextInput::make('nama_rekening')
                    ->required(),
                Select::make('jenis')
                    ->label('Jenis')
                    ->options([
                        'Nikah' => 'Tunjangan Nikah',
                        'Persalinan' => 'Tunjangan Persalinan',
                        'Kematian'  =>  'Tunjangan Kematian',
                    ])
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set){
                        if ($state === 'Nikah') {
                            $set('nominal',1500000);
                        }elseif ($state === 'Persalinan' ) {
                            $set('nominal',2000000);
                        }elseif ($state === 'Kematian') {
                            $set('nominal',10000000);
                        }else {
                            $set('nominal',null);
                        }
                    })
                    ->required(),
                TextInput::make('keterangan')
                    ->required(),
                TextInput::make('nominal')
                    ->label('nominal')
                    ->required()
                    ->disabled()
                    ->dehydrated(true)
                    ->prefix('Rp')
                    ->numeric(),
            ]);
    }
}
