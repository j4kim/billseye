<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Filament\Resources\Customers\CustomerResource;
use App\Models\Customer;
use App\Models\Invoice;
use App\Tools\Ui;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class InvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::systemSection(),

                TextEntry::make('subject'),
                TextEntry::make('date')->date('d.m.Y'),
                TextEntry::make('customer')
                    ->formatStateUsing(fn(Customer $state) => $state->name)
                    ->url(fn(Customer $state): string => CustomerResource::getUrl('view', ['record' => $state]))
                    ->color('primary'),
                TextEntry::make('amount')->numeric()
                    ->money(fn(Invoice $incoice) => $incoice->currency),
                TextEntry::make('state')->badge(),
                TextEntry::make('paid_at')->date('d.m.Y')->placeholder('-'),

                Section::make('Preview')->schema([
                    View::make('invoice.iframe'),
                ])
                    ->columnSpanFull()
                    ->compact()
                    ->collapsible()
                    ->secondary()
                    ->persistCollapsed(),
            ]);
    }
}
