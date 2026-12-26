<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductionPlansTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('production_plans')->insert(array (
            0 =>
            array (
                'id' => 1,
                'product_name' => 'Production 1',
                'quantity_plan' => '100',
                'quantity_expected' => '100',
                'created_at' => '2024-10-15 10:36:22',
                'updated_at' => '2024-10-15 10:36:22',
                'deleted_at' => NULL,
            ),
        ));

    }
}
