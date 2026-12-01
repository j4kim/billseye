<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Tools\CommonInvoiceActions;
use BackedEnum;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class PdfInvoice extends Page
{
    use CommonInvoiceActions;
    use InteractsWithRecord;

    public int $pdfVersion = 0;

    protected static string $resource = InvoiceResource::class;

    protected string $view = 'filament.resources.invoices.pages.pdf-invoice';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocument;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public static function getNavigationLabel(): string
    {
        return 'PDF';
    }

    public function getTitle(): string | Htmlable
    {
        return $this->getNavigationLabel();
    }
}
