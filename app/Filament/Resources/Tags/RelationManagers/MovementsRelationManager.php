<?php

namespace App\Filament\Resources\Tags\RelationManagers;

use App\Filament\Resources\Movements\MovementResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class MovementsRelationManager extends RelationManager
{
    protected static string $relationship = 'movements';

    protected static ?string $relatedResource = MovementResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([]);
    }
}
