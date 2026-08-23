<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ترحيل وتعديل الجدول القائم لإضافة عمود الحماية والقراءة [8]
     */
    public function up(): void
    {
        // نستخدم Schema::table لتعديل الجدول القائم بنجاح بدلاً من إعادة إنشائه
        Schema::table('private_messages', function (Blueprint $table) {
            $table->boolean('is_read')->default(false); 
        });
    }

    /**
     * إلغاء التعديل وحذف العمود
     */
    public function down(): void
    {
        Schema::table('private_messages', function (Blueprint $table) {
            $table->dropColumn('is_read');
        });
    }
};