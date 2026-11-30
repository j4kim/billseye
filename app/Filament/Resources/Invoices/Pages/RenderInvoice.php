<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use BackedEnum;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Icons\Heroicon;

class RenderInvoice extends Page
{
    use InteractsWithRecord;

    protected static string $resource = InvoiceResource::class;

    protected string $view = 'filament.resources.invoices.pages.render-invoice';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCodeBracket;

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
