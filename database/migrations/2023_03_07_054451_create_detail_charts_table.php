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
        Schema::create('detail_charts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_id')->references('id')->on('master_charts');
            $table->foreignId('detail_tabular_id')->references('id')->on('detail_tabulars');
            $table->enum('axis', ['X','Y']);
            $table->boolean('sum_value');
            $table->string('created_by');
            $table->string('modified_by');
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
        Schema::dropIfExists('detail_charts');
    }
};
