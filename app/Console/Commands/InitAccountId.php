<?php

namespace App\Console\Commands;

use App\Models\BankExport;
use App\Models\Movement;
use App\Models\Tag;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:init-account-id')]
#[Description('Set account_id=1 to all bank_exports, movements and tags')]
class InitAccountId extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        BankExport::whereNull('account_id')->update(['account_id' => 1]);
        Movement::whereNull('account_id')->withTrashed()->update(['account_id' => 1]);
        Tag::whereNull('account_id')->update(['account_id' => 1]);
    }
}
