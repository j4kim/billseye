<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Models\Movement;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MovementInfolist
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
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Movement $record): bool => $record->trashed()),
                TextEntry::make('bankExport.id')
                    ->label('Bank export')
                    ->placeholder('-'),
                TextEntry::make('date')
                    ->date(),
                TextEntry::make('type')
                    ->placeholder('-'),
                TextEntry::make('text'),
                TextEntry::make('credit')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('debit')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('comment')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('account_balance')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('transaction_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('traffic_export_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('invoice.id')
                    ->label('Invoice')
                    ->placeholder('-'),
            ]);
    }
}
