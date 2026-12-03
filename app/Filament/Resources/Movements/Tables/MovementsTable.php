<?php

namespace App\Filament\Resources\Movements\Tables;

use App\Filament\Forms\Components\TagPicker;
use App\Models\Movement;
use App\Models\Tag;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\ToggleButtons;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->date('d.m.y')
                    ->sortable(),
                TextColumn::make('text')
                    ->wrap()
                    ->size(TextSize::ExtraSmall)
                    ->searchable(),
                TextColumn::make('credit')
                    ->numeric(2)
                    ->alignEnd()
                    ->sortable()
                    ->color(Color::Blue)
                    ->numeric(2, decimalSeparator: '.', thousandsSeparator: "'")
                    ->searchable()
                    ->summarize(Sum::make()->numeric(2, decimalSeparator: '.', thousandsSeparator: "'")),
                TextColumn::make('debit')
                    ->alignEnd()
                    ->sortable()
                    ->color(Color::Red)
                    ->numeric(2, decimalSeparator: '.', thousandsSeparator: "'")
                    ->searchable()
                    ->summarize(Sum::make()->numeric(2, decimalSeparator: '.', thousandsSeparator: "'")),
                TextColumn::make('tags.value')
                    ->badge()
                    ->wrap()
                    ->color(fn(Tag $relatedRecord) => $relatedRecord->colorName)
                    ->action(
                        EditAction::make('tags')
                            ->label('tags')
                            ->accessSelectedRecords()
                            ->schema([
                                TagPicker::make('tag_ids')
                                    ->afterStateHydrated(function (TagPicker $component, Movement $record) {
                                        $component->state($record->tags()->pluck('tags.id')->toArray());
                                    })
                            ])
                            ->action(function (array $data, Movement $record) {
                                $record->tags()->sync($data['tag_ids']);
                            })
                    ),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->recordUrl(false)
            ->summaries(
                pageCondition: false,
            )
            ->paginated([10, 50, 200]);
    }
}
