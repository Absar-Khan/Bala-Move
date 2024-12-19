<?php

use App\Helper\BookingStatus;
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

            $table->foreignUuid('company_id')->references('id')->on('companies')->onDelete('cascade')->onUpdate('cascade');

            $table->string('job_no')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('whatsaap')->nullable();
            $table->string('from')->nullable();
            $table->string('to')->nullable();

            $table->string('service_type')->nullable();

            $table->string('reminder_date')->nullable();
            $table->string('reminder_note')->nullable();
            $table->string('note')->nullable();
            $table->string('dispatch_note')->nullable();
            $table->string('crew_name')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->integer('discount')->nullable();
            $table->string('address')->nullable();
            $table->string('status')->default(BookingStatus::NEW);
            $table->string('stage')->default(1);
            $table->boolean('email_sent')->default(false);
            $table->timestamp('completed_at')->nullable();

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
