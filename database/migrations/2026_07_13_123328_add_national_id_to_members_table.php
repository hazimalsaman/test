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
    Schema::table('members', function (Blueprint $table) {
        // إذا كنت ستضيف الحقول من الصفر، تأكد أنها موجودة
        $table->string('first_name')->nullable();
        $table->string('father_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('email')->nullable();
        $table->date('birth_date')->nullable();
        $table->string('national_id')->unique();
        $table->string('membership_duration')->nullable();
    });
}
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('members', function (Blueprint $table) {
            //
        });
    }
};
