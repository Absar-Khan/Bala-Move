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
        Schema::create('kitchen_utilities', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('kitchen_trolley')->default(0);
            $table->integer('kitchen_wall_unit')->default(0);
            $table->integer('gas_stove')->default(0);
            $table->integer('kitchen_rack')->default(0);
            $table->integer('cooking_range')->default(0);
            $table->integer('gas_cylinder')->default(0);
            $table->integer('microwave_otg')->default(0);
            $table->integer('water_purifier')->default(0);
            $table->integer('dishwasher')->default(0);
            $table->integer('exhaust_fan')->default(0);
            $table->integer('chimney')->default(0);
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
        Schema::dropIfExists('kitchen_utilities');
    }
};
