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
        DB::statement("ALTER TABLE data_validations DROP CONSTRAINT data_validations_status_check");
        DB::statement("ALTER TABLE data_validations ADD CONSTRAINT data_validations_status_check CHECK (((status)::text = ANY ((ARRAY['new'::character varying, 'approved'::character varying, 'unapproved'::character varying])::text[])))");
        // DB::statement("ALTER TABLE data_validations ALTER COLUMN validated_at DROP NOT NULL");
        // DB::statement("ALTER TABLE data_validations ALTER COLUMN validator DROP NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('data_validations', function (Blueprint $table) {
            //
        });
    }
};
