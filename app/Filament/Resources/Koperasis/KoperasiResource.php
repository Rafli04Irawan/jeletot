<?php

namespace App\Filament\Resources\Koperasis;

use App\Filament\Resources\Koperasis\Pages\CreateKoperasi;
use App\Filament\Resources\Koperasis\Pages\EditKoperasi;
use App\Filament\Resources\Koperasis\Pages\ListKoperasis;
use App\Filament\Resources\Koperasis\Pages\ViewKoperasi;
use App\Filament\Resources\Koperasis\Schemas\KoperasiForm;
use App\Filament\Resources\Koperasis\Schemas\KoperasiInfolist;
use App\Filament\Resources\Koperasis\Tables\KoperasisTable;
use App\Models\Koperasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KoperasiResource extends Resource
{
    protected static ?string $model = Koperasi::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-currency-dollar';

    protected static ?string $recordTitleAttribute = 'Koperasi';

    public static function form(Schema $schema): Schema
    {
        return KoperasiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KoperasiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KoperasisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getPluralModelLabel(): string
    {
        return 'Koperasi'; // menu di sidebar
    }
    public static function getModelLabel(): string
    {
        return 'Koperasi'; // label untuk single data
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKoperasis::route('/'),
            'create' => CreateKoperasi::route('/create'),
            'view' => ViewKoperasi::route('/{record}'),
            'edit' => EditKoperasi::route('/{record}/edit'),
        ];
    }
}
