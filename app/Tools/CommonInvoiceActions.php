<?php

namespace App\Tools;

use App\Enums\InvoiceState;
use App\Filament\Resources\Invoices\Pages\MailInvoice;
use App\Filament\Resources\Invoices\Pages\PdfInvoice;
use App\Filament\Resources\Invoices\Pages\ViewInvoice;
use App\Models\Invoice;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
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
            Action::make('send')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->action(fn(Invoice $record) => dd('todo'))
                ->visible(fn(Component $livewire) => $livewire instanceof MailInvoice),
            ActionGroup::make([
                Action::make('open_pdf')
                    ->label("Open PDF in new tab")
                    ->icon(Heroicon::ArrowUpRight)
                    ->url(fn(Invoice $record) => route('invoices.pdf', ['invoice' => $record]))
                    ->openUrlInNewTab()
                    ->disabled(fn(Invoice $record) => !$record->pdf_path)
                    ->visible(fn(Component $livewire) => $livewire instanceof PdfInvoice),
                Action::make('download_pdf')
                    ->icon(Heroicon::ArrowDownTray)
                    ->url(fn(Invoice $record) => route('invoices.pdf.download', ['invoice' => $record]))
                    ->openUrlInNewTab()
                    ->disabled(fn(Invoice $record) => !$record->pdf_path)
                    ->visible(fn(Component $livewire) => $livewire instanceof PdfInvoice),
                ReplicateAction::make()
                    ->schema([
                        TextInput::make('subject')->required(),
                    ])
                    ->excludeAttributes([
                        'pdf_path',
                        'pdf_generated_at',
                        'email_sent_at',
                        'paid_at',
                        'email_subject',
                    ])
                    ->beforeReplicaSaved(function (Invoice $replica): void {
                        $replica->date = now();
                        $replica->state = InvoiceState::Creating;
                    })
                    ->after(function (Invoice $replica, Invoice $record): void {
                        $replica->invoiceItems()->createMany(
                            $record->invoiceItems()
                                ->select('description', 'quantity', 'order', 'unit_price')
                                ->get()
                                ->toArray()
                        );
                    })
                    ->successRedirectUrl(function (Invoice $replica) {
                        return ViewInvoice::getUrl(['record' => $replica]);
                    })
                    ->modalWidth(Width::Medium)
                    ->color('primary'),
                DeleteAction::make(),
            ])
        ];
    }
}
