<?php

namespace App\Tools;

use App\Models\Invoice;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Icons\Heroicon;

trait CommonInvoiceActions
{
    public function getHeading(): string
    {
        return $this->getRecordTitle();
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
