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
        Schema::table('data_validations', function (Blueprint $table) {
            $table->enum('type', ['insert','update','delete'])->default('insert');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_validations', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
