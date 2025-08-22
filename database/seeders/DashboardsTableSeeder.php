<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('dashboards')->delete();
        
        DB::table('dashboards')->insert(array (
            0 => 
            array (
                'carousel' => '[]',
                'chart' => '[]',
                'article' => '[]',
                'created_by' => 'system',
                'modified_by' => 'system',
                'infobox' => '[]',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
        ));
        
        
    }
}