<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestRun extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'test_runs';

    public const RESULT_SELECT = [
        'p' => 'P',
        'f' => 'F',
    ];

    protected $appends = [
        'passed',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'test_run_code',
        'test_run_type',
        'process_class',
        'date_time',
        'result',
        'test_plan_id',
        'station',
        'order',
        'material',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function test_plan()
    {
        return $this->belongsTo(TestPlan::class, 'test_plan_id');
    }

    public function getPassedAttribute(){

        return $this->result == 'P';
    }
}

