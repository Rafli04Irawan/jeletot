<?php

namespace App\Filament\Resources\Koperasis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\Facades\Auth;

class KoperasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nik')
                    ->label('NIK')
                    ->numeric(decimalPlaces: 0, thousandsSeparator: '')
                    ->sortable(),
                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('keperluan')
                    ->searchable(),
                TextColumn::make('cabang.nama')
                    ->searchable(),
                TextColumn::make('pinjaman')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('simpanan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('lama_angsuran')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('angsuran_pokok')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('potongan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('rekening')
                    ->sortable(),
                TextColumn::make('nama_rek')
                    ->searchable(),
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
                //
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
