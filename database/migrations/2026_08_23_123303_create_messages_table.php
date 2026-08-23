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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // ربط الرسالة بالوجبة الشحنة النشطة وحذفها تلقائياً عند حذف الوجبة
            $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();

            // ربط الرسالة بالمستخدم المرسل (متبرع، جمعية، مندوب)
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->text('message'); // نص الرسالة المكتوبة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
