<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FailuresTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('failures')->insert(array(
            0 =>
                array(
                    'id' => 1,
                    'code' => 'ER001',
                    'failure_type' => NULL,
                    'failure_description' => 'Screwing Torque',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 1,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            1 =>
                array(
                    'id' => 2,
                    'code' => 'ER002',
                    'failure_type' => NULL,
                    'failure_description' => 'Screwing Depth',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 1,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            2 =>
                array(
                    'id' => 3,
                    'code' => 'ER003',
                    'failure_type' => NULL,
                    'failure_description' => 'Screwing Position Failure',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 1,
                    'technician_id' => 1,
                    'test_parameter_id' => null

                ),
            3 =>
                array(
                    'id' => 4,
                    'code' => 'ER004',
                    'failure_type' => NULL,
                    'failure_description' => 'Screw does not enter particle killer',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 1,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            4 =>
                array(
                    'id' => 5,
                    'code' => 'ER005',
                    'failure_type' => NULL,
                    'failure_description' => 'Insufficient dispensing volume',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 2,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            5 =>
                array(
                    'id' => 6,
                    'code' => 'ER006',
                    'failure_type' => NULL,
                    'failure_description' => 'In the TV version, in point 4, DB tronic always fails due to pre-pressure.',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 3,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            6 =>
                array(
                    'id' => 7,
                    'code' => 'ER007',
                    'failure_type' => NULL,
                    'failure_description' => 'Meas U3V3 eror on adapter 1',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 4,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            7 =>
                array(
                    'id' => 8,
                    'code' => 'ER008',
                    'failure_type' => NULL,
                    'failure_description' => 'Error busy timeout frequently after robot pick up and placing new part',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 5,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            8 =>
                array(
                    'id' => 9,
                    'code' => 'ER009',
                    'failure_type' => NULL,
                    'failure_description' => 'Unstable detection of ventillator connector sensor',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 6,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            9 =>
                array(
                    'id' => 10,
                    'code' => 'ER010',
                    'failure_type' => NULL,
                    'failure_description' => 'Massive failed in AOI due to area2 result is above max limit',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 7,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            10 =>
                array(
                    'id' => 11,
                    'code' => 'ER011',
                    'failure_type' => NULL,
                    'failure_description' => 'Robot stop due to busy timeout frequently on tester 4',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 8,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            11 =>
                array(
                    'id' => 12,
                    'code' => 'ER012',
                    'failure_type' => NULL,
                    'failure_description' => 'Printing not centered on paper on -X position',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 9,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            12 =>
                array(
                    'id' => 13,
                    'code' => 'ER013',
                    'failure_type' => NULL,
                    'failure_description' => 'The L64 Character is faulty',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 10,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            13 =>
                array(
                    'id' => 14,
                    'code' => 'ER014',
                    'failure_type' => NULL,
                    'failure_description' => 'The issue arises with PING to DUT',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 11,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            14 =>
                array(
                    'id' => 15,
                    'code' => 'ER015',
                    'failure_type' => NULL,
                    'failure_description' => 'Power supply error',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 12,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            15 =>
                array(
                    'id' => 16,
                    'code' => 'ER016',
                    'failure_type' => NULL,
                    'failure_description' => 'The sensor for the door closure is flickering, thus it needs to be replaced',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 13,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            16 =>
                array(
                    'id' => 17,
                    'code' => 'ER017',
                    'failure_type' => NULL,
                    'failure_description' => 'MBF Test (AM, AM1, SNR)',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 14,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
            17 =>
                array(
                    'id' => 18,
                    'code' => 'ER018',
                    'failure_type' => NULL,
                    'failure_description' => 'Call Ethernet RTH80',
                    'created_at' => NULL,
                    'updated_at' => NULL,
                    'deleted_at' => NULL,
                    'machine_id' => 15,
                    'technician_id' => 1,
                    'test_parameter_id' => null
                ),
        ));
    }
}
