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
        Schema::table('commodities', function (Blueprint $table) {
            $table->enum('type', ['hhk','hhbk']);
            $table->string('photo')->nullable();
            $table->string('smallest_unit');
            $table->boolean('is_phone_wa')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('commodities', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('photo');
            $table->dropColumn('smallest_unit');
            $table->dropColumn('is_phone_wa');
        });
    }
};
