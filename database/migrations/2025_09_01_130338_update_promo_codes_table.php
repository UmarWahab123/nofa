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
        Schema::table('promo_codes', function (Blueprint $table) {
            $table->integer('universal_usage_limit')->nullable();
            $table->integer('minimum_booking_amount')->nullable();
            $table->boolean('is_stackable');
            $table->string('promo_type');
            $table->string('condition')->default('none');
            $table->string('group_deals_book_for')->nullable();
            $table->string('group_deals_pay_for')->nullable();
            $table->string('group_deals_difference')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promo_codes', function (Blueprint $table) {
            $table->dropColumn([
                "universal_usage_limit",
                "minimum_booking_amount",
                "is_stackable",
                "promo_type",
                "condition",
                "group_deals_book_for",
                "group_deals_pay_for",
                "group_deals_difference"
            ]);
        });
    }
};
