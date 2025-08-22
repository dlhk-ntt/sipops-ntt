<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notifications', function (Blueprint $table) {
            DB::statement("ALTER TABLE notifications DROP CONSTRAINT notifications_data_group_check");
            DB::statement("ALTER TABLE notifications ADD CONSTRAINT notifications_data_group_check CHECK (((data_group)::text = ANY ((ARRAY['tabular'::character varying, 'artikel'::character varying, 'komoditas'::character varying, 'galeri'::character varying, 'inbox'::character varying])::text[])))");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('notifications', function (Blueprint $table) {
            //
        });
    }
};
