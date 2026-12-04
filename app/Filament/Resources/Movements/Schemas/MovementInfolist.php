<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Filament\Resources\Movements\Actions\EditTagsAction;
use App\Models\Movement;
use App\Models\Tag;
use App\Tools\Ui;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MovementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::systemSection([
                    TextEntry::make('bankExport.id')
                        ->label('Bank export'),
                    TextEntry::make('deleted_at')
                        ->dateTime()
                        ->visible(fn(Movement $record): bool => $record->trashed()),
                ])->columns(4),
                TextEntry::make('date')
                    ->date("d.m.Y"),
                TextEntry::make('tags.value')
                    ->label("Tags")
                    ->badge()
                    ->color(fn(Tag $relatedRecord) => $relatedRecord->colorName)
                    ->belowContent(
                        EditTagsAction::make()->label(""),
                    ),
                TextEntry::make('text')->columnSpanFull(),
                TextEntry::make('credit')->numeric()->money('CHF'),
                TextEntry::make('debit')->numeric()->money('CHF'),
                TextEntry::make('comment'),
                TextEntry::make('transaction_date')
                    ->date("d.m.Y"),
                TextEntry::make('invoice.id')
                    ->label('Invoice'),
            ]);
    }
}
