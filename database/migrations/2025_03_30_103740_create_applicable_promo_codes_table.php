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
        Schema::create('applicable_promo_codes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('offer_id');
            $table->foreign('offer_id')
                ->references('id')->on('offers')
                ->onDelete('cascade');

            $table->unsignedBigInteger('promo_code_id');
            $table->foreign('promo_code_id')
                ->references('id')->on('promo_codes')
                ->onDelete('cascade');

            $table->string('status')->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicable_promo_codes');
    }
};
