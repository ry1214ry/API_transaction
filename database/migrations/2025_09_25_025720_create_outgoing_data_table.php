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
        Schema::create('outgoing_data', function (Blueprint $table) {
            $table->id();

            // Same columns as incoming
            $table->string('src_account_id')->nullable();
            $table->decimal('amount', 20, 2)->nullable();
            $table->string('create_time')->nullable();
            $table->string('merchant_id')->nullable();
            $table->string('trx_hash')->nullable();
            $table->string('terminalLabel')->nullable();
            $table->string('currency')->default('KHR');
            $table->string('storeName')->nullable();
            $table->string('ext_id')->nullable();
            $table->string('appr_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('trx_short_hash')->nullable();
            $table->string('trn_type')->nullable();
            $table->string('billNumber')->nullable();
            $table->string('fccref')->nullable();
            $table->string('status')->nullable();

            // Optional: link to incoming data
            $table->unsignedBigInteger('incoming_id')->nullable();
            $table->foreign('incoming_id')->references('id')->on('incomming_data')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outgoing_data');
    }
};
