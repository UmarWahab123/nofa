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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('area_id')->references('id')->on('areas')
                ->onDelete('cascade');

            $table->text('name');
            $table->longText('description');
            $table->decimal('price');

            $table->text('inclusions')->nullable();
            $table->text('exclusions')->nullable();
            $table->text('what_to_bring')->nullable();

            $table->string('check_times')->nullable();
            $table->integer('capacity')->nullable();
            $table->integer('available_count')->nullable();
            $table->integer('minimum_ticket_count')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
