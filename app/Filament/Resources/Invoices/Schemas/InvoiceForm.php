<?php

namespace App\Filament\Resources\Invoices\Schemas;

use App\Enums\InvoiceState;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable(),
                TextInput::make('subject')
                    ->required()
                    ->columnSpan(2),
                DatePicker::make('date')
                    ->required()
                    ->default(now()),
                Select::make('currency')
                    ->options(['CHF' => 'CHF', 'EUR' => 'EUR'])
                    ->default('CHF'),
                TextInput::make('amount')
                    ->numeric(),
                RichEditor::make('footer')
                    ->columnSpanFull(),
                Select::make('layout')
                    ->options([
                        'sm' => 'small',
                        'md' => 'medium',
                    ])
                    ->required()
                    ->default('sm'),
                Select::make('state')
                    ->options(InvoiceState::class)
                    ->default(InvoiceState::Creating)
                    ->required(),
                DatePicker::make('paid_at'),
            ])
            ->columns(3);
    }
}
