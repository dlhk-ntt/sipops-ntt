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
        Schema::create('data_validations', function (Blueprint $table) {
            $table->id();
            $table->enum('data_group', ['tabular','artikel','komoditas']);
            $table->text('data_detail');
            $table->foreignId('user_input')->references('id')->on('users');
            $table->timestamp('inputted_at')->useCurrent();
            $table->enum('status', ['approved','unapproved']);
            $table->foreignId('validator')->references('id')->on('users')->nullable();
            $table->timestamp('validated_at')->nullable();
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
        Schema::dropIfExists('data_validations');
    }
};
