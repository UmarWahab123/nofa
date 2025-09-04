<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->enum('status', ['pending', 'active', 'inactive'])->default('pending')->after('area_id');
            $table->timestamp('invitation_sent_at')->nullable()->after('status');
            $table->timestamp('invitation_accepted_at')->nullable()->after('invitation_sent_at');
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'status', 'invitation_sent_at', 'invitation_accepted_at']);
        });
    }
};