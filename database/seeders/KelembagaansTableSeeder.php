<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelembagaansTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('kelembagaans')->delete();
        
        DB::table('kelembagaans')->insert(array (
            0 => 
            array (
                'name' => 'Gapoktan',
                'description' => 'Gapoktan',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            1 => 
            array (
                'name' => 'HKM',
                'description' => 'HKM',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            2 => 
            array (
                'name' => 'Kelompok Masyarakat Pelestari Hutan',
                'description' => 'Kelompok Masyarakat Pelestari Hutan',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            3 => 
            array (
                'name' => 'Koperasi Tani',
                'description' => 'Koperasi Tani',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            4 => 
            array (
                'name' => 'KSU',
                'description' => 'KSU',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            5 => 
            array (
                'name' => 'KT',
                'description' => 'KT',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            6 => 
            array (
                'name' => 'KTH',
                'description' => 'KTH',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            7 => 
            array (
                'name' => 'KWT',
                'description' => 'KWT',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            8 => 
            array (
                'name' => 'LD',
                'description' => 'LD',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            9 => 
            array (
                'name' => 'LPHD',
                'description' => 'LPHD',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
        ));
        
        
    }
}