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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->foreignId('area_id')->constrained('areas')->onDelete('cascade');
            $table->timestamps();
            
            // Add indexes for better query performance
            $table->index(['role_id', 'area_id']); // Composite index for common queries
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
