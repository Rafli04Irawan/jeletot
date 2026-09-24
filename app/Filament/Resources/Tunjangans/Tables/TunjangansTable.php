<?php

namespace App\Filament\Resources\Tunjangans\Tables;

use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\Facades\Auth;


class TunjangansTable
{
    public static function configure(Table $table): Table
    {
        return $table
        
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('no_rekening')
                    ->label('No. Rekening')
                    ->sortable(),
                TextColumn::make('nama_rekening')
                    ->label('Nama Rekening')
                    ->searchable(),
                TextColumn::make('jenis')
                    ->label('Jenis Tunjangan')
                    ->searchable(),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->searchable(),
                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                    // Persetujuan Admin
                ToggleColumn::make('admin_approved')
                    ->label('Persetujuan Admin')
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-o-check')
                    ->offIcon('heroicon-o-x-mark')
                    ->disabled(function () {
                        /** @var \App\Models\User|null $user */
                        $user = Auth::user();
                        return ! $user || ! $user->hasAnyRole(['Admin', 'Super Admin']);
                    }),

                // Persetujuan Korwil
                ToggleColumn::make('korwil_approved')
                    ->label('Persetujuan Korwil')
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-o-check')
                    ->offIcon('heroicon-o-x-mark')
                    ->disabled(function () {
                        /** @var \App\Models\User|null $user */
                        $user = Auth::user();
                        return ! $user || ! $user->hasAnyRole(['Admin', 'Korwil', 'Super Admin']);
        
                    }),
            ])
            ->filters([
                SelectFilter::make('jenis')
                    ->label('Jenis Tunjangan')
                    ->options([
                        'Nikah' => 'Tunjangan Nikah',
                        'Persalinan' => 'Tunjangan Persalinan',
                        'Kematian' => 'Tunjangan Kematian',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
