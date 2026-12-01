<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class PdfInvoice extends Page
{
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

    public function getHeading(): string
    {
        return $this->getRecordTitle();
    }

    public function getTitle(): string | Htmlable
    {
        return $this->getNavigationLabel();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label("Generate PDF")
                ->icon(Heroicon::OutlinedBolt)
                ->action(function (Invoice $record): void {
                    $record->generatePDF();
                    $this->pdfVersion++;
                }),
            ActionGroup::make([
                Action::make('open')
                    ->label("Open PDF in new tab")
                    ->icon(Heroicon::ArrowUpRight)
                    ->url(fn(Invoice $record) => route('invoices.pdf', ['invoice' => $record]))
                    ->openUrlInNewTab()
                    ->disabled(fn(Invoice $record) => !$record->pdf_path),
                Action::make('download')
                    ->icon(Heroicon::ArrowDownTray)
                    ->url(fn(Invoice $record) => route('invoices.pdf.download', ['invoice' => $record]))
                    ->openUrlInNewTab()
                    ->disabled(fn(Invoice $record) => !$record->pdf_path),
            ])
        ];
    }
}
