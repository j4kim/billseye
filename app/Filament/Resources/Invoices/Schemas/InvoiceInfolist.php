<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Models\Invoice;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('System')->schema([
                    TextEntry::make('id'),
                    TextEntry::make('created_at')->dateTime('d.m.Y H:i'),
                    TextEntry::make('updated_at')->dateTime('d.m.Y H:i'),
                ])
                    ->compact()
                    ->collapsed()
                    ->columnSpanFull()
                    ->columns(3),
                TextEntry::make('subject'),
                TextEntry::make('date')->date('d.m.Y'),
                TextEntry::make('customer.name')->label('Customer'),
                TextEntry::make('amount')->numeric()
                    ->money(fn(Invoice $incoice) => $incoice->currency),
                TextEntry::make('state')->badge(),
                TextEntry::make('paid_at')->date('d.m.Y')->placeholder('-'),
            ]);
    }
}
