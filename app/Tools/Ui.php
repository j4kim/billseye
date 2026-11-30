<?php

namespace App\Tools;

use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;

class Ui
{
    public static function systemSection()
    {
        return Section::make('System')->schema([
            TextEntry::make('id'),
            TextEntry::make('created_at')->dateTime('d.m.Y H:i'),
            TextEntry::make('updated_at')->dateTime('d.m.Y H:i'),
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
            TextInput::make('street')->columnSpan(4),
            TextInput::make('building_number')->columnSpan(2),
            TextInput::make('city')->columnSpan(4),
            TextInput::make('country')->columnSpan(2),
        ])->columns(12);
    }

    public static function addressFieldsetInfolist()
    {
        return Fieldset::make('Address')->schema([
            TextEntry::make('name')->columnSpan(6),
            TextEntry::make('email')->columnSpan(6),
            TextEntry::make('street')->columnSpan(4),
            TextEntry::make('building_number')->columnSpan(2),
            TextEntry::make('city')->columnSpan(4),
            TextEntry::make('country')->columnSpan(2),
        ])->columns(12);
    }
}
