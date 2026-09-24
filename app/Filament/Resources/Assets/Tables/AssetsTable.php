<?php

namespace App\Filament\Resources\Assets\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\Facades\Auth;

class AssetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Relasi ke cabang
                TextColumn::make('cabang.nama')
                    ->label('Cabang')
                    ->searchable()
                    ->sortable(),

                // Nama inventaris
                TextColumn::make('inventaris')
                    ->label('Inventaris')
                    ->searchable()
                    ->sortable(),

                // Tanggal dibutuhkan
                TextColumn::make('tanggal_dibutuhkan')
                    ->label('Tanggal Dibutuhkan')
                    ->date('d M Y')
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
                        return !$user || !$user->hasAnyRole(['Admin', 'Super Admin']);
                    })
                    ->sortable(),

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
                        return !$user || !$user->hasAnyRole(['Admin', 'Korwil', 'Super Admin']);
                    })
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
