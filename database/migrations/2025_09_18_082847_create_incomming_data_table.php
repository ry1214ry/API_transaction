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
        Schema::create('incomming_data', function (Blueprint $table) {
            $table->id();
            $table->string('src_account_id')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('create_time')->nullable();
            $table->string('merchant_id')->nullable();
            $table->string('trx_hash', 64)->nullable();
            $table->string('terminalLabel')->nullable();
            $table->string('currency', 3)->nullable()->default('KHR');
            $table->string('storeName')->nullable();
            $table->string('ext_id')->nullable(); // 'id' is a reserved name for the primary key
            $table->string('appr_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('trx_short_hash', 16)->nullable();
            $table->string('trn_type')->nullable();
            $table->string('billNumber')->nullable();
            $table->string('fccref')->nullable();
            $table->string('status')->nullable();
            $table->json('payload')->nullable(); // Store the entire JSON payload
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomming_data');
    }
};
