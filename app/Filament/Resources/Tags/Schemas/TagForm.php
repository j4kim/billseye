<?php

namespace App\Filament\Resources\Tags\Schemas;

use App\Tools\Ui;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::systemSection(),
                TextInput::make('group'),
                TextInput::make('value')
                    ->required(),
                ColorPicker::make('color'),
            ]);
    }
}
