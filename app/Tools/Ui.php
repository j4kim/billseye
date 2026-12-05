<?php

namespace App\Tools;

use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;

class Ui
{
    public static function systemSection(array $additionalEntries = [])
    {
        return Section::make('System')->schema([
            TextEntry::make('id'),
            TextEntry::make('created_at')->dateTime('d.m.Y H:i'),
            TextEntry::make('updated_at')->dateTime('d.m.Y H:i'),
            ...$additionalEntries,
        ])
            ->compact()
            ->collapsed()
            ->columnSpanFull()
            ->columns(3);
    }

    public static function addressFieldset()
    {
        return Fieldset::make('Address')->schema([
            TextInput::make('name')->required()->columnSpan(6),
            TextInput::make('email')->email()->columnSpan(6),

            TextInput::make('street')->columnSpan(9),
            TextInput::make('building_number')->columnSpan(3),

            TextInput::make('postal_code')->columnSpan(3),
            TextInput::make('city')->columnSpan(6),
            TextInput::make('country')->columnSpan(3),
        ])->columns(12);
    }

    public static function addressFieldsetInfolist()
    {
        return Fieldset::make('Address')->schema([
            TextEntry::make('name')->columnSpan(6),
            TextEntry::make('email')->columnSpan(6),

            TextEntry::make('street')->columnSpan(9),
            TextEntry::make('building_number')->columnSpan(3),

            TextEntry::make('postal_code')->columnSpan(3),
            TextEntry::make('city')->columnSpan(6),
            TextEntry::make('country')->columnSpan(3),
        ])->columns(12);
    }
}
