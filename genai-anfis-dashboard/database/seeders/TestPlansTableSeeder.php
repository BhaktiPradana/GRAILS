<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestPlansTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('test_plans')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Test Plan 1',
                'group' => 'Test Plan Group 1',
                'version' => '1',
                'created_at' => '2024-10-15 10:36:37',
                'updated_at' => '2024-10-15 10:36:37',
                'deleted_at' => NULL,
                'production_plan_id' => 1,
            ),
        ));

    }
}
