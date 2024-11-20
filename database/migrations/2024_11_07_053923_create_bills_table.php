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
        Schema::create('bills', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->string('name');
            $table->string('receipt_number');
            $table->string('move_from');
            $table->string('move_to');
            $table->string('payment_type');
            $table->string('payment_amount');
            $table->string('blance');
            $table->string('total');
            $table->string('shifting_date');
            $table->string('payment_mode');
            $table->string('mobile_no');
            $table->string('sig_name')->nullable();
            $table->string('sig_email')->unique()->nullable();
            $table->string('sig_contact')->nullable();
            $table->text('signature')->nullable();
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
        Schema::dropIfExists('bills');
    }
};
