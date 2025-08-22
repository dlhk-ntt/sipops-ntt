<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('users')->delete();
        
        DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 9999,
                'username' => 'visitor',
                'name' => 'Visitor',
                'email' => 'visitor@example.com',
                'phone_no' => '12345678',
                'email_verified_at' => NULL,
                'password' => '-',
                'role' => 'visitor',
                'remember_token' => NULL,
                'created_by' => 'system',
                'modified_by' => 'system',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'status' => 'active',
            ),
        ));
        
        
    }
}