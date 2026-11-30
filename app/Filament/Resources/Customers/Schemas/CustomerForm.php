<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Tools\Ui;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::addressFieldset()->columnSpanFull(),
            ]);
    }
}
