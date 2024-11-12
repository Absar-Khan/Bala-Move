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
        Schema::create('car_conditions', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on( 'bookings')->onDelete('cascade')->onUpdate('cascade');
            // Owner Information
            $table->string('name');
            $table->string('from');
            $table->string('to');
            $table->string('mobile_number');
            $table->string('email_id');
            $table->date('date');

            // Vehicle Details
            $table->string('vehicle_type');
            $table->string('brand_name');
            $table->string('vehicle_number');
            $table->string('color');
            $table->integer('kilometres');

            // Documents
            $table->boolean('puc')->default(false);
            $table->boolean('rc')->default(false);
            $table->boolean('insurance')->default(false);

            // Accessories
            $table->json('accessories')->nullable();
            // $table->boolean('stepney')->default(false);
            // $table->boolean('tool_kit')->default(false);
            // $table->boolean('jack')->default(false);
            // $table->boolean('wheel_cap')->default(false);
            // $table->boolean('left_rear_view')->default(false);
            // $table->boolean('right_rear_view')->default(false);
            // $table->boolean('music_player')->default(false);
            // $table->boolean('parking_sensor')->default(false);
            // $table->boolean('car_camera')->default(false);
            // $table->boolean('lighter')->default(false);
            // $table->boolean('speaker')->default(false);
            // $table->boolean('car_cover')->default(false);
            // $table->boolean('mobile_holder')->default(false);
            // $table->boolean('floor_mat')->default(false);
            // $table->boolean('neck_rest')->default(false);
            // $table->boolean('cushion_pillow')->default(false);
            // $table->boolean('vaccum_cleaner')->default(false);

            // Dent or Other Details
            $table->text('dent_or_other_details')->nullable();

            // Note by Owner
            $table->text('owner_note')->nullable();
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
        Schema::dropIfExists('car_conditions');
    }
};
