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
        Schema::create('money_receipts', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');


            $table->string('sig_name')->nullable();
            $table->string('sig_email')->unique()->nullable();
            $table->string('sig_contact')->nullable();
            $table->text('signature')->nullable();

            $table->string('name')->nullable();
            $table->string('receipt_number')->nullable();
            $table->string('move_from')->nullable();
            $table->string('move_to')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('payment_amount')->nullable();
            $table->string('blance')->nullable();
            $table->string('total')->nullable();
            $table->string('shifting_date')->nullable();
            $table->string('payment_mode')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('reminder')->nullable();
            $table->string('note')->nullable();
            $table->string('tag')->nullable();
            $table->string('status')->default(1);
            $table->softDeletes();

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
        Schema::dropIfExists('money_receipts');
    }
};
