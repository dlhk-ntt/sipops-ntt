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
        Schema::create('input_tabulars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_id');
            $table->foreignId('detail_id');
            $table->string('value');
            $table->foreignId('user_id');
            $table->timestamp('published_at')->nullable();
            $table->enum('status', ['new','unpublished','published']);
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
        Schema::dropIfExists('input_tabulars');
    }
};
