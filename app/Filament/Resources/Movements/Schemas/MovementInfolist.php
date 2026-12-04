<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Movements\Actions\EditTagsAction;
use App\Models\Invoice;
use App\Models\Movement;
use App\Models\Tag;
use App\Tools\Ui;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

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
                TextEntry::make('comment')
                    ->belowContent(
                        EditAction::make('edit-comment')
                            ->label("")
                            ->icon(Heroicon::PencilSquare)
                            ->modalDescription(fn(Movement $record) => $record->text)
                            ->schema([
                                TextInput::make('comment')
                            ])
                            ->modalWidth(Width::Medium)
                    ),
                TextEntry::make('transaction_date')
                    ->date("d.m.Y"),
                TextEntry::make('invoice')
                    ->formatStateUsing(fn(Invoice $state) => collect([$state->id, $state->customer->name, $state->subject])->join(' | '))
                    ->url(fn(Invoice $state): string => InvoiceResource::getUrl('view', ['record' => $state]))
                    ->color('primary')
                    ->belowContent(
                        EditAction::make('associate-invoice')
                            ->modalWidth(Width::ExtraLarge)
                            ->schema(
                                [
                                    Select::make('invoice_id')
                                        ->relationship('invoice', 'subject')
                                        ->getOptionLabelFromRecordUsing(
                                            fn(Invoice $record) => "{$record->date->format('d.m.y')} | {$record->customer->name} | {$record->subject} | {$record->amount}"
                                        )
                                        ->searchable()
                                        ->preload(),
                                ]
                            )
                    ),
            ]);
    }
}
