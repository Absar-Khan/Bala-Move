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
        Schema::create('appliances_home_utilities', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('swing_machine')->default(0);
            $table->integer('vacuum_cleaner')->default(0);
            $table->integer('lamp')->default(0);
            $table->integer('iron_board')->default(0);
            $table->integer('dish_antenna')->default(0);
            $table->integer('decorative_items')->default(0);
            $table->integer('mirror_big')->default(0);
            $table->integer('ladder')->default(0);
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
        Schema::dropIfExists('appliances_home_utilities');
    }
};
