<?php

namespace App\Filament\Resources\Cabangs;

use App\Filament\Resources\Cabangs\Pages\CreateCabang;
use App\Filament\Resources\Cabangs\Pages\EditCabang;
use App\Filament\Resources\Cabangs\Pages\ListCabangs;
use App\Filament\Resources\Cabangs\Pages\ViewCabang;
use App\Filament\Resources\Cabangs\Schemas\CabangForm;
use App\Filament\Resources\Cabangs\Schemas\CabangInfolist;
use App\Filament\Resources\Cabangs\Tables\CabangsTable;
use App\Models\Cabang;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CabangResource extends Resource
{
    protected static ?string $model = Cabang::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-building-office';
    protected static ?string $navigationLabel = 'Cabang';
    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return CabangForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CabangInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CabangsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    /**
     * ✅ Sidebar hanya muncul untuk Super Admin
     */
    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'hasAnyRole')) {
            return $user->hasAnyRole(['Super Admin']); // samakan dengan Seeder
        }

        return false;
    }

    /**
     * ✅ Batasi semua akses CRUD hanya Super Admin
     */
    public static function canViewAny(): bool
    {
        return static::isAllowed();
    }

    public static function canView($record): bool
    {
        return static::isAllowed();
    }

    public static function canCreate(): bool
    {
        return static::isAllowed();
    }

    public static function canEdit($record): bool
    {
        return static::isAllowed();
    }

    public static function canDelete($record): bool
    {
        return static::isAllowed();
    }

    protected static function isAllowed(): bool
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'hasAnyRole')) {
            return $user->hasAnyRole(['Super Admin']); // harus sama persis
        }

        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCabangs::route('/'),
            'create' => CreateCabang::route('/create'),
            'view' => ViewCabang::route('/{record}'),
            'edit' => EditCabang::route('/{record}/edit'),
        ];
    }
}
