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
        Schema::create('commodities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('kelurahan');
            $table->string('kecamatan');
            $table->string('kabkota');
            $table->string('provinsi');
            $table->integer('production_amount');
            $table->integer('unit_price');
            $table->integer('economic_value');
            $table->string('group_name');
            $table->string('sk_ps');
            $table->foreignId('kps_group_id');
            $table->string('address');
            $table->string('contact_person');
            $table->string('contact_person_phone');
            $table->string('contact_person_email');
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
        Schema::dropIfExists('commodities');
    }
};
