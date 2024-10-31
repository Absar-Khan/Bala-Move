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
        Schema::create('furniture_tables', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('office_table')->default(0);
            $table->integer('study_table')->default(0);
            $table->integer('computer_table')->default(0);
            $table->integer('center_table')->default(0);
            $table->integer('teapoy_table')->default(0);
            $table->integer('dinning_table')->default(0);
            $table->integer('bed_side_table')->default(0);
            $table->integer('side_table')->default(0);
            $table->integer('corner_table')->default(0);
            $table->integer('folding_table_small')->default(0);
            $table->integer('folding_table_big')->default(0);
            $table->integer('console_table')->default(0);
            $table->integer('plastic_table')->default(0);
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
        Schema::dropIfExists('furniture_tables');
    }
};
