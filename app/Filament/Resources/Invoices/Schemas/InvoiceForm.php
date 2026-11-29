<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InvoiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('account_id')
                    ->relationship('account', 'name')
                    ->required(),
                Select::make('customer_id')
                    ->relationship('customer', 'name'),
                DatePicker::make('date')
                    ->required(),
                TextInput::make('subject')
                    ->required(),
                TextInput::make('currency'),
                TextInput::make('amount')
                    ->numeric(),
                TextInput::make('discount')
                    ->numeric(),
                Textarea::make('footer')
                    ->columnSpanFull(),
                TextInput::make('state')
                    ->required(),
                TextInput::make('layout')
                    ->required()
                    ->default('md'),
                TextInput::make('pdf_path'),
                DateTimePicker::make('pdf_generated_at'),
                Textarea::make('email_content')
                    ->columnSpanFull(),
                DateTimePicker::make('email_sent_at'),
                TextInput::make('email_subject')
                    ->email(),
                TextInput::make('email_cc')
                    ->email(),
                TextInput::make('email_bcc')
                    ->email(),
                DateTimePicker::make('paid_at'),
                Toggle::make('is_template')
                    ->required(),
                TextInput::make('template_id')
                    ->numeric(),
                Textarea::make('template_data')
                    ->columnSpanFull(),
            ]);
    }
}
