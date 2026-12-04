<?php

namespace App\Filament\Resources\Movements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('bank_export_id')
                    ->relationship('bankExport', 'id'),
                DatePicker::make('date')
                    ->required(),
                TextInput::make('type'),
                TextInput::make('text')
                    ->required(),
                TextInput::make('credit')
                    ->numeric(),
                TextInput::make('debit')
                    ->numeric(),
                Textarea::make('comment')
                    ->columnSpanFull(),
                TextInput::make('account_balance')
                    ->numeric(),
                DatePicker::make('transaction_date'),
                TextInput::make('traffic_export_id')
                    ->numeric(),
                Select::make('invoice_id')
                    ->relationship('invoice', 'id'),
            ]);
    }
}
