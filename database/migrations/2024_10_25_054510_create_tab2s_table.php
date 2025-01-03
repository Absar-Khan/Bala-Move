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
        Schema::create('tab2s', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');

            $table->date('moving_date')->nullable();
            $table->json('multiple_moving_dates')->nullable();
            $table->date('visit_date')->nullable();
            $table->string('time')->nullable();
            $table->boolean('flexible_date')->default(false);
            $table->boolean('one_day_advance')->default(false);
            $table->boolean('shift_in_2_days')->default(false);

            $table->string('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tab2s');
    }
};
