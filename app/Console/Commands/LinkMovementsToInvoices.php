<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Movement;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:link-movements-to-invoices')]
#[Description('Link movements to invoices based og scor_ref fond in text')]
class LinkMovementsToInvoices extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $movements = Movement::all();
        $invoices = Invoice::all();
        foreach ($invoices as $invoice) {
            $this->line($invoice->scor_ref);
            $relatedMovements = $movements->filter(fn(Movement $m) => str_contains($m->text, $invoice->scor_ref));
            if ($relatedMovements->isNotEmpty()) {
                $this->info("Fond " . str("movement")->plural($relatedMovements->count(), true) . " related");
                foreach ($relatedMovements as $m) {
                    $this->comment(collect([$m->id, $m->date, $m->text])->join(' | '));
                    $m->invoice()->associate($invoice)->save();
                }
            }
        }
    }
}
