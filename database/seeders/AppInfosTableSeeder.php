<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppInfosTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('app_infos')->delete();
        
        DB::table('app_infos')->insert(array (
            0 => 
            array (
                'code' => 'SIPOPS',
                'name' => 'Sistem Informasi Perhutanan Sosial',
                'description' => 'Sistem Informasi Perhutanan Sosial untuk provinsi Nusa Tenggara Timur',
                'logo' => 'logo-NTT.png',
                'phone' => '',
                'whatsapp' => '',
                'email' => '',
                'instagram' => '',
                'facebook' => '',
                'twitter' => '',
                'youtube' => '',
                'tiktok' => '',
                'guide_mp4' => '',
                'guide_pdf' => '',
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'landaccess_app' => '{"addr":"https:\\/\\/ps.lahanuntukkehidupan.id","lat":"-2.28","long":"117.59","zoom":"7"}',
            ),
        ));
        
        
    }
}