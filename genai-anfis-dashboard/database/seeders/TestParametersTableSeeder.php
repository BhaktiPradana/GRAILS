<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestParametersTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('test_parameters')->insert(array (
            0 =>
            array (
                'id' => 1,
            'name' => 'screwing_torque_1 (screw_torque_1) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            1 =>
            array (
                'id' => 2,
            'name' => 'screwing_torque_2 (screw_torque_2) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            2 =>
            array (
                'id' => 3,
            'name' => 'screwing_torque_3 (screw_torque_3) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            3 =>
            array (
                'id' => 4,
            'name' => 'screwing_torque_4 (screw_torque_4) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            4 =>
            array (
                'id' => 5,
            'name' => 'screwing_torque_5 (screw_torque_5) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            5 =>
            array (
                'id' => 6,
            'name' => 'screwing_torque_6 (screw_torque_6) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            6 =>
            array (
                'id' => 7,
            'name' => 'screwing_torque_7 (screw_torque_7) [ Nm]',
                'type' => 'range',
                'min_value' => '0.81',
                'max_value' => '0.99',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            7 =>
            array (
                'id' => 8,
            'name' => 'screwing_angle_1 (screw_angle_1) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            8 =>
            array (
                'id' => 9,
            'name' => 'screwing_angle_2 (screw_angle_2) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            9 =>
            array (
                'id' => 10,
            'name' => 'screwing_angle_3 (screw_angle_3) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            10 =>
            array (
                'id' => 11,
            'name' => 'screwing_angle_4 (screw_angle_4) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            11 =>
            array (
                'id' => 12,
            'name' => 'screwing_angle_5 (screw_angle_5) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            12 =>
            array (
                'id' => 13,
            'name' => 'screwing_angle_6 (screw_angle_6) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            13 =>
            array (
                'id' => 14,
            'name' => 'screwing_angle_7 (screw_angle_7) [ °]',
                'type' => 'range',
                'min_value' => '0',
                'max_value' => '180',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            14 =>
            array (
                'id' => 15,
            'name' => 'screwing_depth_1 (screw_depth_1) [ mm]',
                'type' => 'range',
                'min_value' => '8',
                'max_value' => '9.3',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            15 =>
            array (
                'id' => 16,
            'name' => 'screwing_depth_2 (screw_depth_2) [ mm]',
                'type' => 'range',
                'min_value' => '8',
                'max_value' => '9.3',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            16 =>
            array (
                'id' => 17,
            'name' => 'screwing_depth_3 (screw_depth_3) [ mm]',
                'type' => 'range',
                'min_value' => '8',
                'max_value' => '9.45',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            17 =>
            array (
                'id' => 18,
            'name' => 'screwing_depth_4 (screw_depth_4) [ mm]',
                'type' => 'range',
                'min_value' => '7.4',
                'max_value' => '9.3',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            18 =>
            array (
                'id' => 19,
            'name' => 'screwing_depth_5 (screw_depth_5) [ mm]',
                'type' => 'range',
                'min_value' => '8',
                'max_value' => '9.35',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            19 =>
            array (
                'id' => 20,
            'name' => 'screwing_depth_6 (screw_depth_6) [ mm]',
                'type' => 'range',
                'min_value' => '8',
                'max_value' => '9.3',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
            20 =>
            array (
                'id' => 21,
            'name' => 'screwing_depth_7 (screw_depth_7) [ mm]',
                'type' => 'range',
                'min_value' => '8',
                'max_value' => '9.35',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'machine_id' => 1,
            ),
        ));

    }
}
