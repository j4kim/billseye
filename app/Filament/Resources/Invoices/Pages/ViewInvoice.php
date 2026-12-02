<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Tools\CommonInvoiceActions;
use Filament\Resources\Pages\ViewRecord;

class ViewInvoice extends ViewRecord
{
    use CommonInvoiceActions;

    protected static string $resource = InvoiceResource::class;
}
