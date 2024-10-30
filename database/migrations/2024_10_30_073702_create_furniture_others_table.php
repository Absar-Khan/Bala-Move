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
        Schema::create('furniture_others', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('wall_unit')->default(0);
            $table->integer('tv_unit')->default(0);
            $table->integer('small_bookshelf')->default(0);
            $table->integer('big_bookshelf')->default(0);
            $table->integer('crockery_unit')->default(0);
            $table->integer('glass_showcase')->default(0);
            $table->integer('showcase')->default(0);
            $table->integer('marble_mandir_big')->default(0);
            $table->integer('marble_mandir_medium')->default(0);
            $table->integer('wooden_mandir')->default(0);
            $table->integer('dressing_table')->default(0);
            $table->integer('shoe_rack')->default(0);
            $table->integer('bar_unit')->default(0);
            $table->integer('mirror')->default(0);
            $table->integer('corner_stand')->default(0);
            $table->integer('bar_trolley')->default(0);
            $table->integer('file_rack')->default(0);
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
        Schema::dropIfExists('furniture_others');
    }
};
