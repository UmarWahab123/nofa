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
        Schema::create('applied_add_ons', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('ordered_item_id')->nullable();
            $table->foreign('ordered_item_id')
                ->references('id')->on('ordered_items')
                ->onDelete('cascade');

            $table->unsignedBigInteger('add_on_id')->nullable();
            $table->foreign('add_on_id')
                ->references('id')->on('add_ons')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applied_add_ons');
    }
};
