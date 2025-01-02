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
            $table->uuid('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->date('date')->nullable();
            $table->string('number')->nullable();
            $table->string('name')->nullable();
            $table->string('co')->nullable();
            $table->string('mobile')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('gst_number')->nullable();
            $table->date('moving_date')->nullable();
            $table->string('from_name')->nullable();
            $table->text('from_details')->nullable();
            $table->string('to_name')->nullable();
            $table->text('to_details')->nullable();
            $table->text('remarks')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('storage_gst_type')->nullable();
            $table->string('type')->nullable();
            $table->enum('freight_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('freight_value', 10, 2)->nullable();

            $table->enum('packing_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('packing_value', 10, 2)->nullable();

            $table->enum('loading_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('loading_value', 10, 2)->nullable();

            $table->enum('unloading_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('unloading_value', 10, 2)->nullable();

            $table->enum('unpacking_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('unpacking_value', 10, 2)->nullable();

            $table->enum('insurance_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('insurance_value', 10, 2)->nullable();

            $table->enum('car_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('car_value', 10, 2)->nullable();

            $table->enum('storage_visibility', ['include', 'exclude', 'hide'])->nullable();
            $table->decimal('storage_value', 10, 2)->nullable();
            $table->enum('gst_visibility', ['include', 'exclude'])->nullable();
            $table->enum('gst_percentage', ['0', '5', '12', '18'])->default('0')->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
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
        Schema::dropIfExists('bills');
    }
};
