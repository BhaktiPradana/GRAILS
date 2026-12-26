<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestRunResult extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'test_run_results';

    protected $appends = [
        'passed'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'test_run_id',
        'test_parameters_id',
        'value',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function getPassedAttribute()
    {
        $this->load('test_parameters');

        if ($this->value < $this->test_parameters->min_value ||
            $this->value > $this->test_parameters->max_value)
            return false;

        return true;
    }

    public function test_run()
    {
        return $this->belongsTo(TestRun::class, 'test_run_id');
    }

    public function test_parameters()
    {
        return $this->belongsTo(TestParameter::class, 'test_parameters_id');
    }
}
