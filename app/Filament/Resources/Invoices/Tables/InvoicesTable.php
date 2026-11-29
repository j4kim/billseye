<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Models\Invoice;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->numeric(),
                TextColumn::make('date')
                    ->dateTime("d.m.Y")
                    ->extraAttributes(['style' => 'font-variant-numeric: tabular-nums'])
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->searchable(),
                TextColumn::make('subject')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('amount')
                    ->numeric()
                    ->sortable()
                    ->money(fn(Invoice $incoice) => $incoice->currency)
                    ->alignEnd(),
                TextColumn::make('state')
                    ->badge()
                    ->searchable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
