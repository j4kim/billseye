<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->numeric(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('invoices_count')
                    ->label("Invoices")
                    ->counts('invoices')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('invoices_sum_amount')
                    ->label("Amount")
                    ->sum('invoices', 'amount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('invoices_max_date')
                    ->label("Last invoice")
                    ->max('invoices', 'date')
                    ->date("d.m.Y")
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
