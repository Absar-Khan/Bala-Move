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
        Schema::create('furniture_beds', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('double_bed_dismantallable')->default(0);
            $table->integer('double_bed_non_dismantallable')->default(0);
            $table->integer('single_bed_dismantallable')->default(0);
            $table->integer('single_bed_non_dismantallable')->default(0);
            $table->integer('bunk_bed')->default(0);
            $table->integer('folding_cot')->default(0);
            $table->integer('diwan')->default(0);
            $table->integer('hospital_bed')->default(0);
            $table->integer('diwan_cum_bed')->default(0);
            $table->integer('baby_bed')->default(0);
            $table->integer('cradle')->default(0);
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
        Schema::dropIfExists('furniture_beds');
    }
};
