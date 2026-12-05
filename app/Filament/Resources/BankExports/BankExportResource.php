<?php

namespace App\Filament\Resources\BankExports;

use App\Filament\Resources\BankExports\Pages\CreateBankExport;
use App\Filament\Resources\BankExports\Pages\ListBankExports;
use App\Filament\Resources\BankExports\Pages\ViewBankExport;
use App\Filament\Resources\BankExports\RelationManagers\MovementsRelationManager;
use App\Filament\Resources\BankExports\Schemas\BankExportInfolist;
use App\Filament\Resources\BankExports\Tables\BankExportsTable;
use App\Models\BankExport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BankExportResource extends Resource
{
    protected static ?string $model = BankExport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpOnSquare;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?int $navigationSort = 20;

    public static function infolist(Schema $schema): Schema
    {
        return BankExportInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BankExportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MovementsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBankExports::route('/'),
            'create' => CreateBankExport::route('/create'),
            'view' => ViewBankExport::route('/{record}'),
        ];
    }
}
