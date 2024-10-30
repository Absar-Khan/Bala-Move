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
        Schema::create('appliances_t_v_s', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('up_to_28')->default(0);
            $table->integer('from_29_to_43')->default(0);
            $table->integer('from_49_to_55')->default(0);
            $table->integer('above_55')->default(0);
            $table->integer('home_theater')->default(0);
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
        Schema::dropIfExists('appliances_t_v_s');
    }
};
