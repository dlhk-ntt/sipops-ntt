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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from')->references('id')->on('users');
            $table->foreignId('to')->references('id')->on('users');
            $table->enum('data_group', ['tabular','artikel','komoditas']);
            $table->enum('type', ['insert','update','delete','validate-insert','validate-update','validate-delete']);
            $table->text('message');
            $table->boolean('seen')->default(false);
            $table->timestamp('seen_at')->nullable();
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
        Schema::dropIfExists('notifications');
    }
};
