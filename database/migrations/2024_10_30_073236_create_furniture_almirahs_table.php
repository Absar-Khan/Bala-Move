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
        Schema::create('furniture_almirahs', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('half_size_almirah')->default(0);
            $table->integer('double_door_metal_almirah')->default(0);
            $table->integer('double_door_wooden_almirah')->default(0);
            $table->integer('double_door_plastic_almirah')->default(0);
            $table->integer('sliding_door_almirah')->default(0);
            $table->integer('triple_door_metal_almirah')->default(0);
            $table->integer('triple_door_wooden_almirah')->default(0);
            $table->integer('four_door_metal_almirah')->default(0);
            $table->integer('four_door_wooden_almirah')->default(0);
            $table->integer('five_door_metal_almirah')->default(0);
            $table->integer('five_door_wooden_almirah')->default(0);
            $table->integer('small_chest_of_drawer')->default(0);
            $table->integer('medium_chest_of_drawer')->default(0);
            $table->integer('cloth_wardrobe')->default(0);
            $table->integer('sliding_door_wardrobe')->default(0);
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
        Schema::dropIfExists('furniture_almirahs');
    }
};
