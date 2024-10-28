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
        Schema::create('tab5s', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');            $table->string('full_address_to_add_stop')->nullable();
            $table->string('full_address_to')->nullable();
            $table->string('size')->nullable();
            $table->integer('floor_to')->nullable();
            $table->string('lift_to')->nullable();
            $table->string('distance_to')->nullable();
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
        Schema::dropIfExists('tab5s');
    }
};
