<?php

use App\Models\Invoice;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('invoices/{invoice}/preview', function (Invoice $invoice) {
    return view('invoice.preview', ['invoice' => $invoice]);
})->name('invoices.preview');

Route::get('invoices/{invoice}/pdf', function (Invoice $invoice) {
    if ($invoice->pdf_path) {
        $pdf = Storage::get($invoice->pdf_path);
        return response($pdf)->header('Content-Type', 'application/pdf');
    }
    return "No PDF generated for this invoice";
})->name('invoices.pdf');

Route::get('invoices/{invoice}/pdf/download', function (Invoice $invoice) {
    return Storage::download($invoice->pdf_path, $invoice->pdfFilename);
})->name('invoices.pdf.download');
