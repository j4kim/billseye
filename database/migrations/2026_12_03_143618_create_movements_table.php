<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId("bank_export_id")->nullable()->constrained()->nullOnDelete();
            $table->date("date");
            $table->string("type")->nullable();
            $table->string("text", 2048);
            $table->decimal("credit", 8, 2)->nullable();
            $table->decimal("debit", 8, 2)->nullable();
            $table->text("comment")->nullable();
            $table->decimal('account_balance', 9, 2)->nullable();
            $table->date('transaction_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};
