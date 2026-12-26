<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionPlan extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'production_plans';

    public $appends = [
        'ff_total',
        'fp_total',
        'fpy_percentage',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'product_name',
        'quantity_plan',
        'quantity_expected',
        'machine_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    protected function getFfTotalAttribute()
    {
        return TestRun::with('test_plan', 'test_plan.production_plan')
            ->where('result', 'f')
            ->whereRelation('test_plan.production_plan', 'id', $this->id)
            ->count();
    }

    protected function getFpTotalAttribute()
    {
        return TestRun::with('test_plan', 'test_plan.production_plan')
            ->where('result', 'p')
            ->orWhere('result', '')
            ->whereRelation('test_plan.production_plan', 'id', $this->id)
            ->count();
    }

    protected function getFpyPercentageAttribute()
    {
        return $this->fp_total != null && $this->ff_total != null
            ? round((((($this->fp_total + $this->ff_total) - $this->ff_total) / ($this->fp_total + $this->ff_total)) * 100), 2)
            : null;
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class, 'machine_id');
    }

}
