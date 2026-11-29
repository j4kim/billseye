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
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('iban')->nullable(true)->change();
            $table->string('street')->nullable(true)->change();
            $table->integer('postal_code')->nullable(true)->change();
            $table->string('city')->nullable(true)->change();
            $table->string('country')->nullable(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('iban')->nullable(true)->change();
            $table->string('street')->nullable(true)->change();
            $table->integer('postal_code')->nullable(true)->change();
            $table->string('city')->nullable(true)->change();
            $table->string('country')->nullable(true)->change();
        });
    }
};
