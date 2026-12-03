<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Sprain\SwissQrBill\Reference\RfCreditorReferenceGenerator;

#[Signature('app:init-scor-ref')]
#[Description('Fill scor_ref in all invoices')]
class InitScorRef extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        foreach (Invoice::all() as $invoice) {
            $invoice->scor_ref = RfCreditorReferenceGenerator::generate($invoice->id);
            $invoice->save();
        }
    }
}
