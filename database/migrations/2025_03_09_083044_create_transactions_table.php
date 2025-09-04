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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('payment_reference_id');
            $table->string('resource_id');
            $table->string('service_type');
            $table->string('payment_gateway');
            $table->string('status')->default('active');
            $table->dateTime('paid_at')->nullable();

            $table->bigInteger('amount');
            $table->bigInteger('amount_before_vat');

            $table->unsignedBigInteger('transactor_id');
            $table->foreign('transactor_id')
                ->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
