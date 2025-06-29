<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('garages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seats_id')->nullable();
            $table->string('section');
            $table->unsignedBigInteger('bus_stop_id'); // ✅ تعديل الاسم إلى bus_stop_id
            $table->unsignedBigInteger('schedule_id');
            $table->timestamps();

            // ✅ المفاتيح الأجنبية
            $table->foreign('seats_id')->references('id')->on('seats')->onDelete('cascade');
            $table->foreign('bus_stop_id')->references('id')->on('bus_stops')->onDelete('cascade'); // ✅ تصحيح اسم الجدول
            $table->foreign('schedule_id')->references('id')->on('schedules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garages');
    }
};
