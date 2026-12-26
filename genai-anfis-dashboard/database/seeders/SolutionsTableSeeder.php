<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SolutionsTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('solutions')->insert(array (
            0 =>
            array (
                'id' => 1,
                'reasoning' => 'The screw torque does not comply with the limit',
                'solution' => 'Cleaning Spring',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 1,
            ),
            1 =>
            array (
                'id' => 2,
                'reasoning' => 'The screw depth does not comply with the limit',
                'solution' => 'Cleaning Toolbit',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 2,
            ),
            2 =>
            array (
                'id' => 3,
                'reasoning' => 'The x and y positions do not match',
                'solution' => 'Cleaning Mouthpiece',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 3,
            ),
            3 =>
            array (
                'id' => 4,
                'reasoning' => '1. Screw does not come down from the feeder',
                'solution' => 'Cleaning Screw Feeder',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 4,
            ),
            4 =>
            array (
                'id' => 5,
                'reasoning' => '2. Screw stuck in the hole above the particle killer',
                'solution' => 'Cleaning Particle killer',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 4,
            ),
            5 =>
            array (
                'id' => 6,
                'reasoning' => 'intermittent',
                'solution' => 'Replace dispensing motor for component B',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 5,
            ),
            6 =>
            array (
                'id' => 7,
                'reasoning' => 'The pressure sensor cable is damaged so that the signal at a certain position is incorrect.',
                'solution' => 'Temporarily fix by moving the cable.',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 6,
            ),
            7 =>
            array (
                'id' => 8,
                'reasoning' => '',
                'solution' => 'Trigger mechanical movement using IO viewer',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 7,
            ),
            8 =>
            array (
                'id' => 9,
                'reasoning' => '-',
                'solution' => 're-optimize alignment of sensor',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 9,
            ),
            9 =>
            array (
                'id' => 10,
                'reasoning' => '-',
                'solution' => 'adjust Z in upward position ',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 10,
            ),
            10 =>
            array (
                'id' => 11,
                'reasoning' => '-',
                'solution' => 'Engineer  adjust the pressure for adaptor closed',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 11,
            ),
            11 =>
            array (
                'id' => 12,
                'reasoning' => '-',
                'solution' => 'Try to adjust position in labeler program but its not working or printing still the same. adjust and align paper position but it still moving clean all rollers emptied roll for out paper',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 12,
            ),
            12 =>
            array (
                'id' => 13,
                'reasoning' => 'Despite appearing good in the camera inspection and visually  it fails during the test run',
                'solution' => 'reprinting the label and checking its condition',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 13,
            ),
            13 =>
            array (
                'id' => 14,
                'reasoning' => '-',
                'solution' => 'Restart the power supply up to 4 times as we wait for the heating result to reach the maximum or as required  which is above 59',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 14,
            ),
            14 =>
            array (
                'id' => 15,
                'reasoning' => '-',
                'solution' => 'restart power supply up to 4 times and it is now functioning properly',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 15,
            ),
            15 =>
            array (
                'id' => 16,
                'reasoning' => '-',
                'solution' => 'Replace the door sensor',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 16,
            ),
            16 =>
            array (
                'id' => 17,
                'reasoning' => 'The temperature in the engine tower was detected at 35.1 degrees Celsius',
                'solution' => 'taken was to shut down the machine for about 10 minutes  then restart it and conduct monitoring. The temperature has dropped to 33 degrees',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 17,
            ),
            17 =>
            array (
                'id' => 18,
                'reasoning' => '-',
                'solution' => 'cleaning the pins',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 18,
            ),
            18 =>
            array (
                'id' => 19,
                'reasoning' => 'The screw torque does not comply with the limit',
                'solution' => 'Change Toolbit',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 1,
            ),
            19 =>
            array (
                'id' => 20,
                'reasoning' => 'The screw depth does not comply with the limit',
                'solution' => 'Change Z axis',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 2,
            ),
            20 =>
            array (
                'id' => 21,
                'reasoning' => 'The x and  y positions do not match',
                'solution' => 'Adjust value x and y',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 3,
            ),
            21 =>
            array (
                'id' => 22,
                'reasoning' => '1. Screw does not come down from the feeder',
                'solution' => 'Adjust position Feeder',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 4,
            ),
            22 =>
            array (
                'id' => 23,
                'reasoning' => 'Despite appearing good in the camera inspection and visually it fails during the test run',
                'solution' => 'Cleaning the white label',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 13,
            ),
            23 =>
            array (
                'id' => 24,
                'reasoning' => 'The temperature in the engine tower was detected at 35.1 degrees Celsius',
                'solution' => '',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 17,
            ),
            24 =>
            array (
                'id' => 25,
                'reasoning' => '-',
                'solution' => 'unplugging and plugging back the ethernet connection',
                'created_at' => NULL,
                'updated_at' => NULL,
                'deleted_at' => NULL,
                'failure_id' => 18,
            ),
        ));

    }
}
