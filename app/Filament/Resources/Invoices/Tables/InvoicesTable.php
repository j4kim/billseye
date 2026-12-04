<?php

namespace App\Filament\Resources\Invoices\Tables;

use App\Enums\InvoiceState;
use App\Filament\Resources\Customers\RelationManagers\InvoicesRelationManager;
use App\Models\Invoice;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\QueryBuilder\Constraints\DateConstraint;
use Filament\QueryBuilder\Constraints\SelectConstraint;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\QueryBuilder;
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
                    ->searchable()
                    ->hiddenOn(InvoicesRelationManager::class),
                TextColumn::make('subject')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('amount')
                    ->numeric()
                    ->sortable()
                    ->money(fn(Invoice $incoice) => $incoice->currency)
                    ->alignEnd()
                    ->summarize(Sum::make()->money('CHF')),
                TextColumn::make('state')
                    ->badge()
                    ->searchable(),
                TextColumn::make('movements_count')
                    ->label("Mvmnts")
                    ->counts('movements')
                    ->sortable()
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                QueryBuilder::make()
                    ->constraints([
                        DateConstraint::make('date'),
                        SelectConstraint::make('state')
                            ->options(InvoiceState::class),
                    ]),
            ])
            ->deferFilters(false)
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->summaries(
                pageCondition: false,
            );
    }
}
