<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'id'    => 1,
                'title' => 'user_management_access',
            ],
            [
                'id'    => 2,
                'title' => 'permission_create',
            ],
            [
                'id'    => 3,
                'title' => 'permission_edit',
            ],
            [
                'id'    => 4,
                'title' => 'permission_show',
            ],
            [
                'id'    => 5,
                'title' => 'permission_delete',
            ],
            [
                'id'    => 6,
                'title' => 'permission_access',
            ],
            [
                'id'    => 7,
                'title' => 'role_create',
            ],
            [
                'id'    => 8,
                'title' => 'role_edit',
            ],
            [
                'id'    => 9,
                'title' => 'role_show',
            ],
            [
                'id'    => 10,
                'title' => 'role_delete',
            ],
            [
                'id'    => 11,
                'title' => 'role_access',
            ],
            [
                'id'    => 12,
                'title' => 'user_create',
            ],
            [
                'id'    => 13,
                'title' => 'user_edit',
            ],
            [
                'id'    => 14,
                'title' => 'user_show',
            ],
            [
                'id'    => 15,
                'title' => 'user_delete',
            ],
            [
                'id'    => 16,
                'title' => 'user_access',
            ],
            [
                'id'    => 17,
                'title' => 'master_access',
            ],
            [
                'id'    => 18,
                'title' => 'technician_create',
            ],
            [
                'id'    => 19,
                'title' => 'technician_edit',
            ],
            [
                'id'    => 20,
                'title' => 'technician_show',
            ],
            [
                'id'    => 21,
                'title' => 'technician_delete',
            ],
            [
                'id'    => 22,
                'title' => 'technician_access',
            ],
            [
                'id'    => 23,
                'title' => 'machine_create',
            ],
            [
                'id'    => 24,
                'title' => 'machine_edit',
            ],
            [
                'id'    => 25,
                'title' => 'machine_show',
            ],
            [
                'id'    => 26,
                'title' => 'machine_delete',
            ],
            [
                'id'    => 27,
                'title' => 'machine_access',
            ],
            [
                'id'    => 28,
                'title' => 'transaction_access',
            ],
            [
                'id'    => 29,
                'title' => 'failure_create',
            ],
            [
                'id'    => 30,
                'title' => 'failure_edit',
            ],
            [
                'id'    => 31,
                'title' => 'failure_show',
            ],
            [
                'id'    => 32,
                'title' => 'failure_delete',
            ],
            [
                'id'    => 33,
                'title' => 'failure_access',
            ],
            [
                'id'    => 34,
                'title' => 'solution_create',
            ],
            [
                'id'    => 35,
                'title' => 'solution_edit',
            ],
            [
                'id'    => 36,
                'title' => 'solution_show',
            ],
            [
                'id'    => 37,
                'title' => 'solution_delete',
            ],
            [
                'id'    => 38,
                'title' => 'solution_access',
            ],
            [
                'id'    => 39,
                'title' => 'llm_vector_history_create',
            ],
            [
                'id'    => 40,
                'title' => 'llm_vector_history_edit',
            ],
            [
                'id'    => 41,
                'title' => 'llm_vector_history_show',
            ],
            [
                'id'    => 42,
                'title' => 'llm_vector_history_delete',
            ],
            [
                'id'    => 43,
                'title' => 'llm_vector_history_access',
            ],
            [
                'id'    => 44,
                'title' => 'llm_response_create',
            ],
            [
                'id'    => 45,
                'title' => 'llm_response_edit',
            ],
            [
                'id'    => 46,
                'title' => 'llm_response_show',
            ],
            [
                'id'    => 47,
                'title' => 'llm_response_delete',
            ],
            [
                'id'    => 48,
                'title' => 'llm_response_access',
            ],
            [
                'id'    => 49,
                'title' => 'setting_create',
            ],
            [
                'id'    => 50,
                'title' => 'setting_edit',
            ],
            [
                'id'    => 51,
                'title' => 'setting_show',
            ],
            [
                'id'    => 52,
                'title' => 'setting_delete',
            ],
            [
                'id'    => 53,
                'title' => 'setting_access',
            ],
            [
                'id'    => 54,
                'title' => 'util_access',
            ],
            [
                'id'    => 55,
                'title' => 'test_parameter_create',
            ],
            [
                'id'    => 56,
                'title' => 'test_parameter_edit',
            ],
            [
                'id'    => 57,
                'title' => 'test_parameter_show',
            ],
            [
                'id'    => 58,
                'title' => 'test_parameter_delete',
            ],
            [
                'id'    => 59,
                'title' => 'test_parameter_access',
            ],
            [
                'id'    => 60,
                'title' => 'me_access',
            ],
            [
                'id'    => 61,
                'title' => 'production_plan_create',
            ],
            [
                'id'    => 62,
                'title' => 'production_plan_edit',
            ],
            [
                'id'    => 63,
                'title' => 'production_plan_show',
            ],
            [
                'id'    => 64,
                'title' => 'production_plan_delete',
            ],
            [
                'id'    => 65,
                'title' => 'production_plan_access',
            ],
            [
                'id'    => 66,
                'title' => 'test_plan_create',
            ],
            [
                'id'    => 67,
                'title' => 'test_plan_edit',
            ],
            [
                'id'    => 68,
                'title' => 'test_plan_show',
            ],
            [
                'id'    => 69,
                'title' => 'test_plan_delete',
            ],
            [
                'id'    => 70,
                'title' => 'test_plan_access',
            ],
            [
                'id'    => 71,
                'title' => 'test_run_create',
            ],
            [
                'id'    => 72,
                'title' => 'test_run_edit',
            ],
            [
                'id'    => 73,
                'title' => 'test_run_show',
            ],
            [
                'id'    => 74,
                'title' => 'test_run_delete',
            ],
            [
                'id'    => 75,
                'title' => 'test_run_access',
            ],
            [
                'id'    => 76,
                'title' => 'test_run_result_create',
            ],
            [
                'id'    => 77,
                'title' => 'test_run_result_edit',
            ],
            [
                'id'    => 78,
                'title' => 'test_run_result_show',
            ],
            [
                'id'    => 79,
                'title' => 'test_run_result_delete',
            ],
            [
                'id'    => 80,
                'title' => 'test_run_result_access',
            ],
            [
                'id'    => 81,
                'title' => 'dataset_access',
            ],
            [
                'id'    => 82,
                'title' => 'dataset_parameter_create',
            ],
            [
                'id'    => 83,
                'title' => 'dataset_parameter_edit',
            ],
            [
                'id'    => 84,
                'title' => 'dataset_parameter_show',
            ],
            [
                'id'    => 85,
                'title' => 'dataset_parameter_delete',
            ],
            [
                'id'    => 86,
                'title' => 'dataset_parameter_access',
            ],
            [
                'id'    => 87,
                'title' => 'dataset_parameter_value_create',
            ],
            [
                'id'    => 88,
                'title' => 'dataset_parameter_value_edit',
            ],
            [
                'id'    => 89,
                'title' => 'dataset_parameter_value_show',
            ],
            [
                'id'    => 90,
                'title' => 'dataset_parameter_value_delete',
            ],
            [
                'id'    => 91,
                'title' => 'dataset_parameter_value_access',
            ],
            [
                'id'    => 92,
                'title' => 'profile_password_edit',
            ],
            [
                'id'    => 93,
                'title' => 'admin_access',
            ],
            [
                'id'    => 94,
                'title' => 'user_access',
            ],
        ];

        Permission::insert($permissions);
    }
}
