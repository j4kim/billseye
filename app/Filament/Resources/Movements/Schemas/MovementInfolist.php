<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Filament\Resources\BankExports\BankExportResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Movements\Actions\EditTagsAction;
use App\Models\BankExport;
use App\Models\Invoice;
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
                    TextEntry::make('bankExport')
                        ->formatStateUsing(fn(BankExport $state) => $state->id)
                        ->url(fn(BankExport $state): string => BankExportResource::getUrl('view', ['record' => $state]))
                        ->color('primary'),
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
                TextEntry::make('invoice')
                    ->formatStateUsing(fn(Invoice $state) => collect([$state->id, $state->customer->name, $state->subject])->join(' | '))
                    ->url(fn(Invoice $state): string => InvoiceResource::getUrl('view', ['record' => $state]))
                    ->color('primary'),
            ]);
    }
}
