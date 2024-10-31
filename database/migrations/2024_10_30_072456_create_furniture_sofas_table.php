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
        Schema::create('furniture_sofas', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('single_seater_sofa')->default(0);
            $table->integer('twoseatersofa')->default(0);
            $table->integer('threeseatersofa')->default(0);
            $table->integer('fourseatersofa')->default(0);
            $table->integer('fiveseatersofa')->default(0);
            $table->integer('sixseatersofa')->default(0);
            $table->integer('reclinersofa')->default(0);
            $table->integer('sofa_cum_bed')->default(0);
            $table->integer('l_shape_sofa')->default(0);
            $table->integer('puffy')->default(0);
            $table->integer('settee')->default(0);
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
        Schema::dropIfExists('furniture_sofas');
    }
};
