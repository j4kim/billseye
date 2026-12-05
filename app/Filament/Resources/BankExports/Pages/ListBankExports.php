<?php

namespace App\Filament\Resources\BankExports\Pages;

use App\Filament\Resources\BankExports\BankExportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBankExports extends ListRecords
{
    protected static string $resource = BankExportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
