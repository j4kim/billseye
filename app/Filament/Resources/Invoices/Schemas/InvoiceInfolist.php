<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Movements\MovementResource;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Movement;
use App\Tools\Ui;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::systemSection([
                    TextEntry::make('scor_ref'),
                ])->columns(4),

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
                TextEntry::make('movements')
                    ->visible(fn(Invoice $record) => $record->movements->isNotEmpty())
                    ->formatStateUsing(fn(Movement $state) => collect([$state->id, $state->date->format('d.m.Y'), $state->creditdebit])->join(' | '))
                    ->url(fn(Movement $state): string => MovementResource::getUrl('view', ['record' => $state]))
                    ->color('primary')
                    ->listWithLineBreaks(),
            ]);
    }
}
