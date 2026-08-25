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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            // ربط التقييم بالوجبة الشحنة المكتملة
            $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();

            // العضو الذي يقوم بالتقييم (Rater) والعضو الذي يتم تقييمه (Ratee)
            $table->foreignId('rater_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ratee_id')->constrained('users')->cascadeOnDelete();

            $table->integer('rating'); // عدد النجوم من 1 إلى 5
            $table->text('comment')->nullable(); // تعليق أو مراجعة نصية اختيارية
            $table->string('type'); // نوع التقييم: driver_by_receiver, donor_by_receiver, driver_by_donor, donor_by_driver

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
