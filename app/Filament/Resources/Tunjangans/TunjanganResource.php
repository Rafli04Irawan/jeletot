<?php

namespace App\Filament\Resources\Tunjangans;

use App\Filament\Resources\Tunjangans\Pages\CreateTunjangan;
use App\Filament\Resources\Tunjangans\Pages\EditTunjangan;
use App\Filament\Resources\Tunjangans\Pages\ListTunjangans;
use App\Filament\Resources\Tunjangans\Pages\ViewTunjangan;
use App\Filament\Resources\Tunjangans\Schemas\TunjanganForm;
use App\Filament\Resources\Tunjangans\Schemas\TunjanganInfolist;
use App\Filament\Resources\Tunjangans\Tables\TunjangansTable;
use App\Models\Tunjangan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TunjanganResource extends Resource
{
    protected static ?string $model = Tunjangan::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-user';

    protected static ?string $recordTitleAttribute = 'Tunjangan';

    public static function form(Schema $schema): Schema
    {
        return TunjanganForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TunjanganInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TunjangansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
     public static function getPluralModelLabel(): string
    {
        return 'Tunjangan'; // menu di sidebar
    }
    public static function getModelLabel(): string
    {
        return 'Tunjangan'; // label untuk single data
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTunjangans::route('/'),
            'create' => CreateTunjangan::route('/create'),
            'view' => ViewTunjangan::route('/{record}'),
            'edit' => EditTunjangan::route('/{record}/edit'),
        ];
    }
}
