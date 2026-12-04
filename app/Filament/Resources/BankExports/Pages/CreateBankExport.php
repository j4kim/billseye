<?php

namespace App\Filament\Resources\BankExports\Pages;

use App\Filament\Resources\BankExports\BankExportResource;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;

class CreateBankExport extends CreateRecord
{
    protected static string $resource = BankExportResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('file_path'),
            ]);
    }
}
