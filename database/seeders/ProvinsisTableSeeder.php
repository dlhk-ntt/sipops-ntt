<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinsisTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('provinsis')->delete();
        
        DB::table('provinsis')->insert(array (
            0 => 
            array (
                'name' => 'Nanggroe Aceh Darussalam',
                'capital' => 'Banda Aceh',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 11,
            ),
            1 => 
            array (
                'name' => 'Sumatra Utara',
                'capital' => 'Medan',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 12,
            ),
            2 => 
            array (
                'name' => 'Sumatra Barat',
                'capital' => 'Padang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 13,
            ),
            3 => 
            array (
                'name' => 'Riau',
                'capital' => 'Pekanbaru',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 14,
            ),
            4 => 
            array (
                'name' => 'Jambi',
                'capital' => 'Jambi',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 15,
            ),
            5 => 
            array (
                'name' => 'Sumatra Selatan',
                'capital' => 'Palembang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 16,
            ),
            6 => 
            array (
                'name' => 'Bengkulu',
                'capital' => 'Bengkulu',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 17,
            ),
            7 => 
            array (
                'name' => 'Lampung',
                'capital' => 'Bandar Lampung',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 18,
            ),
            8 => 
            array (
                'name' => 'Kepulauan Bangka Belitung',
                'capital' => 'Pangkalpinang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 19,
            ),
            9 => 
            array (
                'name' => 'Kepulauan Riau',
                'capital' => 'Tanjungpinang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 21,
            ),
            10 => 
            array (
                'name' => 'DKI Jakarta',
                'capital' => '',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 31,
            ),
            11 => 
            array (
                'name' => 'Jawa Barat',
                'capital' => 'Bandung',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 32,
            ),
            12 => 
            array (
                'name' => 'Jawa Tengah',
                'capital' => 'Semarang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 33,
            ),
            13 => 
            array (
                'name' => 'DI Yogyakarta',
                'capital' => 'Yogyakarta',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 34,
            ),
            14 => 
            array (
                'name' => 'Jawa Timur',
                'capital' => 'Surabaya',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 35,
            ),
            15 => 
            array (
                'name' => 'Banten',
                'capital' => 'Serang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 36,
            ),
            16 => 
            array (
                'name' => 'Bali',
                'capital' => 'Denpasar',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 51,
            ),
            17 => 
            array (
                'name' => 'Nusa Tenggara Barat',
                'capital' => 'Mataram',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 52,
            ),
            18 => 
            array (
                'name' => 'Nusa Tenggara Timur',
                'capital' => 'Kupang',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
            ),
            19 => 
            array (
                'name' => 'Kalimantan Barat',
                'capital' => 'Pontianak',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 61,
            ),
            20 => 
            array (
                'name' => 'Kalimantan Tengah',
                'capital' => 'Palangka Raya',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 62,
            ),
            21 => 
            array (
                'name' => 'Kalimantan Selatan',
                'capital' => 'Banjarbaru',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 63,
            ),
            22 => 
            array (
                'name' => 'Kalimantan Timur',
                'capital' => 'Samarinda',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 64,
            ),
            23 => 
            array (
                'name' => 'Kalimantan Utara',
                'capital' => 'Tanjung Selor',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 65,
            ),
            24 => 
            array (
                'name' => 'Sulawesi Utara',
                'capital' => 'Manado',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 71,
            ),
            25 => 
            array (
                'name' => 'Sulawesi Tengah',
                'capital' => 'Palu',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 72,
            ),
            26 => 
            array (
                'name' => 'Sulawesi Selatan',
                'capital' => 'Makassar',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 73,
            ),
            27 => 
            array (
                'name' => 'Sulawesi Tenggara',
                'capital' => 'Kendari',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 74,
            ),
            28 => 
            array (
                'name' => 'Gorontalo',
                'capital' => 'Gorontalo',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 75,
            ),
            29 => 
            array (
                'name' => 'Sulawesi Barat',
                'capital' => 'Mamuju',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 76,
            ),
            30 => 
            array (
                'name' => 'Maluku',
                'capital' => 'Ambon',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 81,
            ),
            31 => 
            array (
                'name' => 'Maluku Utara',
                'capital' => 'Sofifi',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 82,
            ),
            32 => 
            array (
                'name' => 'Papua Barat',
                'capital' => 'Manokwari',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 91,
            ),
            33 => 
            array (
                'name' => 'Papua',
                'capital' => 'Jayapura',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 94,
            ),
            34 => 
            array (
                'name' => 'Papua Barat Daya',
                'capital' => 'Sorong',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 99,
            ),
            35 => 
            array (
                'name' => 'Papua Pegunungan',
                'capital' => 'Wamena',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 99,
            ),
            36 => 
            array (
                'name' => 'Papua Tengah',
                'capital' => 'Nabire',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 99,
            ),
            37 => 
            array (
                'name' => 'Papua Selatan',
                'capital' => 'Merauke',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 99,
            ),
        ));
        
        
    }
}