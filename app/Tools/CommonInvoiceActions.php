<?php

namespace App\Tools;

use App\Enums\InvoiceState;
use App\Filament\Resources\Invoices\Pages\ViewInvoice;
use App\Models\Invoice;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;

trait CommonInvoiceActions
{
    public function getHeading(): string
    {
        return $this->getRecordTitle();
    }

    public function getMainActions(): array
    {
        return [];
    }

    public function getGroupActions(): array
    {
        return [];
    }

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getMainActions(),
            ActionGroup::make([
                ...$this->getGroupActions(),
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
