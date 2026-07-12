<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // الاسم الكامل
        $table->string('national_id')->unique(); // رقم الهوية الفريد المكون من 11 رقم [cite: 349]
        $table->string('phone'); // رقم الهاتف [cite: 350]
        $table->string('membership_type'); // نوع باقة الاشتراك (عادي، VIP، سنوي) [cite: 354]
        $table->string('photo')->nullable(); // مسار الصورة الشخصية (اختياري) [cite: 351]
        $table->string('status')->default('Active'); // حالة العضو الافتراضية (نشط) [cite: 346]
        $table->timestamps(); // تاريخ الاشتراك وتحديث البيانات تلقائياً [cite: 351]
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
