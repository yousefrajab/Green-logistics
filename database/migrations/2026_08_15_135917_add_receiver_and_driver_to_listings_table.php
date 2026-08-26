<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->foreignId('receiver_id')->nullable()->constrained('users')->nullOnDelete();

            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropForeign(['receiver_id']);
            $table->dropForeign(['driver_id']);
            $table->dropColumn(['receiver_id', 'driver_id']);
        });
    }
};

