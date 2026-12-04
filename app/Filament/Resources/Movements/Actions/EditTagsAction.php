<?php

namespace App\Filament\Resources\Movements\Actions;

use App\Filament\Forms\Components\TagPicker;
use App\Models\Movement;
use App\Models\Tag;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;

class EditTagsAction extends EditAction
{
    public static function getDefaultName(): ?string
    {
        return 'edit-tags';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->icon(Heroicon::PencilSquare)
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
            });
    }
}
