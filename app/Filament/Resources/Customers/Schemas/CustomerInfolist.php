<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Tools\Ui;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::systemSection(),
                Ui::addressFieldsetInfolist()->columnSpanFull(),
            ]);
    }
}
