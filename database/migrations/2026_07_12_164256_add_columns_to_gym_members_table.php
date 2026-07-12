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
        Schema::table('gym_members', function (Blueprint $table) {
            $table->date('birth_date')->nullable();
            $table->date('membership_start_date')->nullable();
            $table->string('national_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('membership_type')->nullable();
            $table->string('photo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gym_members', function (Blueprint $table) {
            $table->dropColumn(['birth_date', 'membership_start_date', 'national_id', 'phone', 'membership_type', 'photo']);
        });
    }
};