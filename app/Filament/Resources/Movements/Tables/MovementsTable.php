<?php

namespace App\Filament\Resources\Movements\Tables;

use App\Filament\Forms\Components\TagPicker;
use App\Models\Movement;
use App\Models\Tag;
use Carbon\Carbon;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;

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
                    ->searchable()
                    ->description(fn(Movement $record): string => $record->comment),
                TextColumn::make('creditdebit')
                    ->label('Amount')
                    ->alignEnd()
                    ->color(fn($state) => $state > 0 ? Color::Blue : Color::Red)
                    ->numeric(2, decimalSeparator: '.', thousandsSeparator: "'")
                    ->sortable()
                    ->searchable()
                    ->summarize(Sum::make()->numeric(2, decimalSeparator: '.', thousandsSeparator: "'")),
                TextColumn::make('tags.value')
                    ->badge()
                    ->wrap()
                    ->color(fn(Tag $relatedRecord) => $relatedRecord->colorName)
                    ->action(
                        EditAction::make('tags')
                            ->label('tags')
                            ->modalDescription(fn(Movement $record) => $record->text)
                            ->accessSelectedRecords()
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
            ])
            ->defaultSort('date', 'desc')
            ->searchable(['comment'])
            ->filters([
                SelectFilter::make('tags')
                    ->multiple()
                    ->relationship('tags', 'value', hasEmptyOption: true)
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('creditdebit')
                    ->label('Credit/Debit')
                    ->placeholder('All')
                    ->trueLabel('Credit')
                    ->falseLabel('Debit')
                    ->queries(
                        true: fn(Builder $query) => $query->whereNotNull('credit'),
                        false: fn(Builder $query) => $query->whereNotNull('debit'),
                        blank: fn(Builder $query) => $query,
                    ),
                Filter::make('date_from')
                    ->form([
                        DatePicker::make('date_from'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date', '>=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (! $data['date_from']) {
                            return null;
                        }

                        return 'From ' . Carbon::parse($data['date_from'])->format('d.m.y');
                    }),
                Filter::make('date_to')
                    ->form([
                        DatePicker::make('date_to'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date_to'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (! $data['date_to']) {
                            return null;
                        }

                        return 'To ' . Carbon::parse($data['date_to'])->format('d.m.y');
                    }),
                TrashedFilter::make(),
            ])
            ->deferFilters(false)
            ->persistFiltersInSession()
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make('edit-comment')
                        ->label('Comment')
                        ->modalDescription(fn(Movement $record) => $record->text)
                        ->schema([
                            TextInput::make('comment')
                        ])
                        ->modalWidth(Width::Medium)
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('add-tags')
                        ->color('primary')
                        ->icon(Heroicon::Tag)
                        ->schema([
                            TagPicker::make('tag_ids')
                                ->label("Tags")
                                ->tags(Tag::all())
                                ->columnSpanFull()
                        ])
                        ->action(function (array $data, Collection $records) {
                            $records->each(
                                fn(Movement $movement) =>
                                $movement->tags()->syncWithoutDetaching($data['tag_ids'])
                            );
                        }),
                    BulkAction::make('remove-tags')
                        ->color('primary')
                        ->icon(Heroicon::Minus)
                        ->schema([
                            TagPicker::make('tag_ids')
                                ->label("Tags")
                                ->selectedLabel("To be removed")
                                ->tags(function (Component $livewire) {
                                    $records = $livewire->getSelectedTableRecords();
                                    return $records->load('tags')
                                        ->flatMap->tags
                                        ->unique('id')
                                        ->values();
                                })
                                ->columnSpanFull()
                        ])
                        ->action(function (array $data, Collection $records) {
                            $records->each(
                                fn(Movement $movement) =>
                                $movement->tags()->detach($data['tag_ids'])
                            );
                        }),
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
