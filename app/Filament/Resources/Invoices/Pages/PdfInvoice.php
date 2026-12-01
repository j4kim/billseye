<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use App\Tools\CommonInvoiceActions;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class PdfInvoice extends Page
{
    use CommonInvoiceActions;
    use InteractsWithRecord;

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

    public function getMainActions(): array
    {
        return [
            Action::make('generate_pdf')
                ->label("Generate PDF")
                ->icon(Heroicon::OutlinedBolt)
                ->action(fn(Invoice $record) => $record->generatePDF()),
        ];
    }

    public function getGroupActions(): array
    {
        return [
            Action::make('open_pdf')
                ->label("Open PDF in new tab")
                ->icon(Heroicon::ArrowUpRight)
                ->url(fn(Invoice $record) => route('invoices.pdf', ['invoice' => $record]))
                ->openUrlInNewTab()
                ->disabled(fn(Invoice $record) => !$record->pdf_path),
            Action::make('download_pdf')
                ->icon(Heroicon::ArrowDownTray)
                ->url(fn(Invoice $record) => route('invoices.pdf.download', ['invoice' => $record]))
                ->openUrlInNewTab()
                ->disabled(fn(Invoice $record) => !$record->pdf_path),
        ];
    }
}
