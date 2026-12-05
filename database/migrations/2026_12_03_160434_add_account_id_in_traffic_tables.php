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
        Schema::table('bank_exports', function (Blueprint $table) {
            $table->foreignId('account_id')->nullable()->constrained()->restrictOnDelete();
        });
        Schema::table('movements', function (Blueprint $table) {
            $table->foreignId('account_id')->nullable()->constrained()->restrictOnDelete();
        });
        Schema::table('tags', function (Blueprint $table) {
            $table->foreignId('account_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_exports', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
            $table->dropColumn('account_id');
        });
        Schema::table('movements', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
            $table->dropColumn('account_id');
        });
        Schema::table('tags', function (Blueprint $table) {
            $table->dropForeign(['account_id']);
            $table->dropColumn('account_id');
        });
    }
};
