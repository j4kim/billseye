<?php

namespace App\Filament\Resources\Invoices\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InvoiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('account.name')
                    ->label('Account'),
                TextEntry::make('customer.name')
                    ->label('Customer')
                    ->placeholder('-'),
                TextEntry::make('date')
                    ->date(),
                TextEntry::make('subject'),
                TextEntry::make('currency')
                    ->placeholder('-'),
                TextEntry::make('amount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('discount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('footer')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('state'),
                TextEntry::make('layout'),
                TextEntry::make('pdf_path')
                    ->placeholder('-'),
                TextEntry::make('pdf_generated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('email_content')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('email_sent_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('email_subject')
                    ->placeholder('-'),
                TextEntry::make('email_cc')
                    ->placeholder('-'),
                TextEntry::make('email_bcc')
                    ->placeholder('-'),
                TextEntry::make('paid_at')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('is_template')
                    ->boolean(),
                TextEntry::make('template_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('template_data')
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }
}
