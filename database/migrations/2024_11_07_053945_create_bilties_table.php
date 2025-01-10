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
        Schema::create('bilties', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('booking_id')->references('id')->on('bookings')->onDelete('cascade')->onUpdate('cascade');
            $table->string('lr_number')->nullable();
            $table->date('lr_date')->nullable();
            $table->string('from_location')->nullable();
            $table->string('to_location')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('mobile_number')->nullable();
            $table->enum('risk_carrier', ['carrier', 'owner'])->nullable();

            // Consignor fields
            $table->string('consignor_name')->nullable();
            $table->string('consignor_pincode')->nullable();
            $table->text('consignor_address')->nullable();
            $table->string('consignor_mobile')->nullable();
            $table->string('consignor_gst')->nullable();

            // Consignee fields
            $table->string('consignee_name')->nullable();
            $table->string('consignee_pincode')->nullable();
            $table->text('consignee_address')->nullable();
            $table->string('consignee_city')->nullable();
            $table->string('consignee_mobile')->nullable();
            $table->string('consignee_gst')->nullable();

            // Goods details fields
            $table->text('goods_description')->nullable();
            $table->string('number')->nullable();
            $table->float('actual_weight')->nullable();
            $table->float('charged_weight')->nullable();
            $table->enum('weight_unit', ['kg', 'm3', 'ltr', 'CBM', 'cft', 'ftl', 'none'])->nullable();
            $table->text('private_marks')->nullable();
            $table->text('note')->nullable();

            // Insurance fields
            $table->string('insurance_company')->nullable();
            $table->string('policy_number')->nullable();
            $table->date('policy_date')->nullable();
            $table->decimal('insurance_amount', 10, 2)->nullable();

            // Halting charges fields
            $table->decimal('halting_amount', 10, 2)->nullable();
            $table->decimal('halting_per_day', 10, 2)->nullable();

            // Payments fields
            $table->decimal('freight', 10, 2)->nullable();
            $table->decimal('to_pay', 10, 2)->nullable();
            $table->string('payable_at')->nullable();
            $table->string('paid')->nullable();
            $table->string('packing')->nullable();

            $table->string('loading')->nullable();
            $table->string('unloading')->nullable();
            $table->decimal('other_charges', 10, 2)->nullable();
            $table->string('gst_payable')->nullable();
            $table->string('st_charge')->nullable();
            $table->string('gst_charge')->nullable();
            $table->string('total')->nullable();
            $table->string('status')->default('1');

            // invoice
            $table->string('invoice_number')->nullable();
            $table->string('goods_value')->nullable();
            $table->string('date')->nullable();
            $table->string('reminder')->nullable();
            $table->string('tag')->nullable();
            $table->string('car_condition_number')->nullable();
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
        Schema::dropIfExists('bilties');
    }
};
