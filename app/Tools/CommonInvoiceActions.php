<?php

namespace App\Tools;

use App\Filament\Resources\Invoices\Pages\PdfInvoice;
use App\Models\Invoice;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Livewire\Component;

trait CommonInvoiceActions
{
    public function getHeading(): string
    {
        return $this->getRecordTitle();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate_pdf')
                ->label("Generate PDF")
                ->icon(Heroicon::OutlinedBolt)
                ->action(fn(Invoice $record) => $record->generatePDF())
                ->visible(fn(Component $livewire) => $livewire instanceof PdfInvoice),
            ActionGroup::make([
                Action::make('generate_pdf_2')
                    ->label("Generate PDF")
                    ->icon(Heroicon::OutlinedBolt)
                    ->action(fn(Invoice $record) => $record->generatePDF())
                    ->visible(fn(Component $livewire) => !$livewire instanceof PdfInvoice),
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
                DeleteAction::make(),
            ])
        ];
    }
}
