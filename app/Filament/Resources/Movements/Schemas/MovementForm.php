<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Filament\Resources\Invoices\Tables\InvoicesTable;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\ModalTableSelect;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')->required(),
                // todo: tags
                TextEntry::make('text')->columnSpanFull(),
                TextEntry::make('credit')->numeric()->money('CHF'),
                TextEntry::make('debit')->numeric()->money('CHF'),
                TextInput::make('comment'),
                ModalTableSelect::make('invoice_id')
                    ->relationship('invoice', 'subject')
                    ->tableConfiguration(InvoicesTable::class)
            ]);
    }
}
