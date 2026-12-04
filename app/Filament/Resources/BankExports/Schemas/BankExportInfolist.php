<?php

namespace App\Filament\Resources\BankExports\Schemas;

use App\Tools\Ui;
use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BankExportInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::systemSection(),
                TextEntry::make('start_date')
                    ->date('d.m.Y H:i'),
                TextEntry::make('end_date')
                    ->date('d.m.Y H:i'),
                TextEntry::make('type'),
                CodeEntry::make('content')
                    ->columnSpanFull()
                    ->copyable(),
            ]);
    }
}
