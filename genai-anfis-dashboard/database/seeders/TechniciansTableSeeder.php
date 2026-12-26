<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechniciansTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('technicians')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Admin Technician',
                'created_at' => '2024-10-08 16:09:58',
                'updated_at' => '2024-10-08 16:09:58',
                'deleted_at' => NULL,
                'user_id' => 1,
            ),
        ));

    }
}
