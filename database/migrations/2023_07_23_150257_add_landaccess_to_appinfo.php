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
        Schema::table('app_infos', function (Blueprint $table) {
            $table->string('landaccess_app')->default('{"addr": "","lat": "-2.28","long": "117.59","zoom": "5"}');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_infos', function (Blueprint $table) {
            $table->dropColumn('landaccess_app');
        });
    }
};
