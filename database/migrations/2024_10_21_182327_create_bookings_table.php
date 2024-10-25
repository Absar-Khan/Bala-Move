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
        Schema::create('bookings', function (Blueprint $table) {
            $table->UUID('id')->primary();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('representative_id')->nullable();
            $table->foreign('representative_id')->references('id')->on('users')->onDelete('cascade');

            $table->foreignUuid('company_id')->references('id')->on('companies')->onDelete('cascade')->onUpdate('cascade');

            $table->string('job_no')->nullable();
            $table->string('name');
            $table->string('from');
            $table->string('to');
            $table->string('full_address')->nullable();
            $table->string('mobile_number');
            $table->string('whatsaap')->nullable();
            $table->string('email')->nullable();
            $table->string('shifting_date')->nullable();
            $table->string('shifting_time')->nullable();
            $table->string('visit_date')->nullable();
            $table->string('flexible_date')->default(0);
            $table->string('one_day_advance')->default(0);
            $table->string('shift_in_2_days')->default(0);

            $table->string('service_type')->nullable();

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
        Schema::dropIfExists('bookings');
    }
};
