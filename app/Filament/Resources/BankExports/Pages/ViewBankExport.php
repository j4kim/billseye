<?php

namespace App\Filament\Resources\BankExports\Pages;

use App\Filament\Resources\BankExports\BankExportResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBankExport extends ViewRecord
{
    protected static string $resource = BankExportResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
