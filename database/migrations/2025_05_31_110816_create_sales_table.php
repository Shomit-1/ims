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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->string('work_order_number')->nullable();
            $table->date('work_order_date')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('tax_amount', 10, 2)->nullable();
            $table->decimal('total_payable_amount', 10, 2);
            $table->enum('payment_status', ['pending', 'completed', 'failed'])->default('pending'); // pending, completed, failed
            $table->enum('payment_method', ['bank_transfer', 'credit', 'cash'])->default('bank_transfer'); // credit, cash, bank_transfer
            $table->text('notes')->nullable();
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('sub_sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sale_id');
            $table->unsignedBigInteger('device_type_id');
            $table->unsignedBigInteger('device_model_id');
            $table->string('device_serial_number');
            $table->decimal('sale_price', 10, 2);
            $table->foreign('sale_id')->references('id')->on('sales')->onDelete('cascade');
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
        Schema::dropIfExists('sub_sales');
        Schema::dropIfExists('sales');
    }
};
