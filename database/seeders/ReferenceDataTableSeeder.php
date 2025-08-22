<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferenceDataTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('reference_data')->delete();
        
        DB::table('reference_data')->insert(array (
            0 => 
            array (
                'table_name' => 'provinsis',
                'name' => 'Provinsi',
                'url' => '/admin/provinsi',
                'icon' => 'fa-map-pin',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            1 => 
            array (
                'table_name' => 'kabkotas',
                'name' => 'Kabupaten/Kota',
                'url' => '/admin/kabkota',
                'icon' => 'fa-city',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            2 => 
            array (
                'table_name' => 'categories',
                'name' => 'Kategori',
                'url' => '/admin/category',
                'icon' => 'fa-list-ul',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            3 => 
            array (
                'table_name' => 'kps_groups',
                'name' => 'Kelompok KPS',
                'url' => '/admin/kpsgroup',
                'icon' => 'fa-address-card',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            4 => 
            array (
                'table_name' => 'p_s_schemes',
                'name' => 'Skema Perhutanan Sosial',
                'url' => '/admin/psscheme',
                'icon' => 'fa-tree',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            5 => 
            array (
                'table_name' => 'kelembagaans',
                'name' => 'Kelembagaan',
                'url' => '/admin/kelembagaan',
                'icon' => 'fa-users',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            6 => 
            array (
                'table_name' => 'kups_classes',
                'name' => 'Kelas KUPS',
                'url' => '/admin/kupsclass',
                'icon' => 'fa-star',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
            7 => 
            array (
                'table_name' => 'item_units',
                'name' => 'Satuan Barang',
                'url' => '/admin/unit',
                'icon' => 'fa-file',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ),
        ));
        
        
    }
}