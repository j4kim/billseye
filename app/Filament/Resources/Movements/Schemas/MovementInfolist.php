<?php

namespace App\Filament\Resources\Movements\Schemas;

use App\Filament\Forms\Components\TagPicker;
use App\Models\Movement;
use App\Models\Tag;
use App\Tools\Ui;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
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
                        EditAction::make('edit-tags')
                            ->label("")
                            ->icon(Heroicon::PencilSquare)
                            ->modalDescription(fn(Movement $record) => $record->text)
                            ->schema([
                                Grid::make(4)->schema([
                                    TextEntry::make('date')
                                        ->date('d.m.Y'),
                                    TextEntry::make('debit')
                                        ->numeric(2, decimalSeparator: '.', thousandsSeparator: "'"),
                                    TextEntry::make('credit')
                                        ->numeric(2, decimalSeparator: '.', thousandsSeparator: "'"),
                                    TextEntry::make('comment'),
                                ]),
                                TagPicker::make('tag_ids')
                                    ->label("Tags")
                                    ->tags(Tag::all())
                                    ->afterStateHydrated(function (TagPicker $component, Movement $record) {
                                        $component->state($record->tags()->pluck('tags.id')->toArray());
                                    })
                                    ->columnSpanFull()
                            ])
                            ->action(function (array $data, Movement $record) {
                                $record->tags()->sync($data['tag_ids']);
                            })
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
