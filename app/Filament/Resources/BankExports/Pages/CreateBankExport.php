<?php

namespace App\Filament\Resources\BankExports\Pages;

use App\Filament\Resources\BankExports\BankExportResource;
use App\Tools\PostfinanceImporter;
use Exception;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CreateBankExport extends CreateRecord
{
    protected static string $resource = BankExportResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('file_path')
                    ->directory('billseye/' . app()->environment() . '/bank-exports')
                    ->getUploadedFileNameForStorageUsing(
                        fn(TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName())
                            ->prepend(now()->format("YmdHis") . '_'),
                    ),
                Select::make('type')
                    ->required()
                    ->default("postfinance")
                    ->options([
                        'postfinance' => 'postfinance'
                    ]),
                Checkbox::make('igrore_duplicates'),
            ]);
    }

    protected function handleRecordCreation(array $data): Model
    {
        $importer = match ($data['type']) {
            "postfinance" => new PostfinanceImporter($data['file_path']),
            default => throw new Exception("Unsupported file type")
        };

        $importer->import($data['igrore_duplicates']);

        return $importer->bankExport;
    }
}
