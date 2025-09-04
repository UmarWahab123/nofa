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
        Schema::create('date_time_statuses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('offer_id')->nullable();
            $table->foreign('offer_id')
                ->references('id')->on('offers')
                ->onDelete('cascade');

            $table->unsignedBigInteger('time_option_id')->nullable();
            $table->foreign('time_option_id')
                ->references('id')->on('time_options')
                ->onDelete('cascade');

            $table->unsignedBigInteger('booking_id')->nullable();
            $table->foreign('booking_id')
                ->references('id')->on('bookings')
                ->onDelete('cascade');

            $table->date('date');
            $table->string('status');
            $table->string('mode');
            $table->dateTime('hold_until')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('date_time_status');
    }
};
