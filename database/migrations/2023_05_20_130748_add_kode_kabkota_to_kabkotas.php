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
        Schema::table('kabkotas', function (Blueprint $table) {
            $table->integer('kode_prov')->nullable();
            $table->integer('kode_kabkota')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kabkotas', function (Blueprint $table) {
            $table->dropColumn('kode_prov');
            $table->dropColumn('kode_kabkota');
        });
    }
};
