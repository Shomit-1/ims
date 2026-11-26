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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('gst_invoice_number');
            $table->date('gst_invoice_date');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('tax_amount', 10, 2)->nullable();
            $table->decimal('total_payable_amount', 10, 2);
            $table->enum('payment_status',['pending','completed','failed'])->default('pending'); // pending, completed, failed
            $table->enum('payment_method',['bank_transfer','credit','cash'])->default('bank_transfer'); // credit, cash, bank_transfer
            $table->text('notes')->nullable();
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('sub_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('device_type_id');
            $table->unsignedBigInteger('device_model_id');
            $table->string('device_serial_number');
            $table->decimal('purchase_price', 10, 2);
            $table->decimal('sale_price', 10, 2);
            $table->foreign('purchase_id')->references('id')->on('purchases')->onDelete('cascade');
            $table->foreign('device_type_id')->references('id')->on('device_types')->onDelete('cascade');
            $table->foreign('device_model_id')->references('id')->on('device_models')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_purchases');
        Schema::dropIfExists('purchases');
    }
};
