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
        Schema::table('master_tabulars', function (Blueprint $table) {
            $table->string('table_name')->default('');
            $table->enum('is_generated', ['yes', 'no'])->default('no');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('master_tabulars', function (Blueprint $table) {
            $table->dropColumn('table_name');
            $table->dropColumn('is_generated');
        });
    }
};
