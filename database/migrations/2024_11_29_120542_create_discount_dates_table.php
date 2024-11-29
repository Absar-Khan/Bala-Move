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
        Schema::create('discount_dates', function (Blueprint $table) {
            $table->UUID('id')->primary();
            $table->foreignUuid('company_id')->references('id')->on('companies')->onDelete('cascade')->onUpdate('cascade');
            $table->string('discount_date')->nullable();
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
        Schema::dropIfExists('discount_dates');
    }
};
