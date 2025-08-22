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
        Schema::create('detail_tabulars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_id');
            $table->string('name');
            $table->string('datatype');
            $table->string('created_by');
            $table->string('modified_by');
            $table->enum('status', ['active','inactive']);
            $table->integer('order')->default(99);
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
        Schema::dropIfExists('detail_tabulars');
    }
};
