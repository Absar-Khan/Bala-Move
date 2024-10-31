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
        Schema::create('furniture_chairs', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('plastic_chair')->default(0);
            $table->integer('dinning_table_chair')->default(0);
            $table->integer('office_chair')->default(0);
            $table->integer('computer_chair')->default(0);
            $table->integer('rocking_chair')->default(0);
            $table->integer('bean_bag')->default(0);
            $table->integer('puffy')->default(0);
            $table->integer('folding_chair')->default(0);
            $table->integer('bench')->default(0);
            $table->integer('wooden_chair')->default(0);
            $table->integer('cane_chair')->default(0);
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
        Schema::dropIfExists('furniture_chairs');
    }
};
