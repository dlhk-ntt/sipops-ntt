<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KabkotasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('kabkotas')->delete();
        
        DB::table('kabkotas')->insert(array (
            0 => 
            array (
                'name' => 'Alor',
                'capital' => 'Kalabahi',
                'capital_lat' => '-8.2213196841439',
                'capital_long' => '124.53838185817',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 7,
            ),
            1 => 
            array (
                'name' => 'Belu',
                'capital' => 'Atambua',
                'capital_lat' => '-9.1062553080159',
                'capital_long' => '124.88866155702',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 6,
            ),
            2 => 
            array (
                'name' => 'Ende',
                'capital' => 'Ende',
                'capital_lat' => '-8.8442188215825',
                'capital_long' => '121.6434469021',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 11,
            ),
            3 => 
            array (
                'name' => 'Flores Timur',
                'capital' => 'Larantuka',
                'capital_lat' => '-8.3259908725315',
                'capital_long' => '122.99367222652',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 9,
            ),
            4 => 
            array (
                'name' => 'Kupang',
                'capital' => 'Oelamasi',
                'capital_lat' => '-10.080252764659',
                'capital_long' => '123.86953170155',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 3,
            ),
            5 => 
            array (
                'name' => 'Lembata',
                'capital' => 'Lewoleba',
                'capital_lat' => '-8.3742707188764',
                'capital_long' => '123.41882761192',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 8,
            ),
            6 => 
            array (
                'name' => 'Malaka',
                'capital' => 'Betun',
                'capital_lat' => '-9.5687597252154',
                'capital_long' => '124.90178655447',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 21,
            ),
            7 => 
            array (
                'name' => 'Manggarai',
                'capital' => 'Ruteng',
                'capital_lat' => '-8.6100746507999',
                'capital_long' => '120.46613426149',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 13,
            ),
            8 => 
            array (
                'name' => 'Manggarai Barat',
                'capital' => 'Labuan Bajo',
                'capital_lat' => '-8.4930341369655',
                'capital_long' => '119.88827670912',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 15,
            ),
            9 => 
            array (
                'name' => 'Manggarai Timur',
                'capital' => 'Borong',
                'capital_lat' => '-8.814506977795',
                'capital_long' => '120.60796197488',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 19,
            ),
            10 => 
            array (
                'name' => 'Nagekeo',
                'capital' => 'Mbay',
                'capital_lat' => '-8.5672147033888',
                'capital_long' => '121.26358528151',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 18,
            ),
            11 => 
            array (
                'name' => 'Ngada',
                'capital' => 'Bajawa',
                'capital_lat' => '-8.7855674167261',
                'capital_long' => '120.97088935241',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 12,
            ),
            12 => 
            array (
                'name' => 'Rote Ndao',
                'capital' => 'Baa',
                'capital_lat' => '-10.737326190647',
                'capital_long' => '123.03491592394',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 14,
            ),
            13 => 
            array (
                'name' => 'Sabu Raijua',
                'capital' => 'Seba',
                'capital_lat' => '-10.457100039823',
                'capital_long' => '121.87659831971',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 20,
            ),
            14 => 
            array (
                'name' => 'Sikka',
                'capital' => 'Maumere',
                'capital_lat' => '-8.6198173282446',
                'capital_long' => '122.2207597391',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 10,
            ),
            15 => 
            array (
                'name' => 'Sumba Barat',
                'capital' => 'Waikabubak',
                'capital_lat' => '-9.6317234466674',
                'capital_long' => '119.41203548721',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 1,
            ),
            16 => 
            array (
                'name' => 'Sumba Barat Daya',
                'capital' => 'Tambolaka',
                'capital_lat' => '-9.4284545859751',
                'capital_long' => '119.23843826523',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 17,
            ),
            17 => 
            array (
                'name' => 'Sumba Tengah',
                'capital' => 'Waibakul',
                'capital_lat' => '-9.6221208508085',
                'capital_long' => '119.60086458614',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 16,
            ),
            18 => 
            array (
                'name' => 'Sumba Timur',
                'capital' => 'Waingapu',
                'capital_lat' => '-9.6499962044879',
                'capital_long' => '120.26672435778',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 2,
            ),
            19 => 
            array (
                'name' => 'Timor Tengah Selatan',
                'capital' => 'Soe',
                'capital_lat' => '-9.8725924199478',
                'capital_long' => '124.30314737005',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 4,
            ),
            20 => 
            array (
                'name' => 'Timor Tengah Utara',
                'capital' => 'Kefamenanu',
                'capital_lat' => '-9.4486088289489',
                'capital_long' => '124.476662847',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 5,
            ),
            21 => 
            array (
                'name' => 'Kota Kupang',
                'capital' => 'Kupang',
                'capital_lat' => '-10.163595278676',
                'capital_long' => '123.60084385288',
                'provinsi_id' => 19,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'kode_prov' => 53,
                'kode_kabkota' => 71,
            ),
        ));
        
        
    }
}