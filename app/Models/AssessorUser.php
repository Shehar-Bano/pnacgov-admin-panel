<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessorUser extends Model
{
    protected $connection = 'assessor_mysql';
    protected $table = 'users';

    protected $fillable = [
        'assessor_name',
        'date_from',
        'date_to',
        'no_of_days',
        'status',
        'assessment_plan_id',
    ];

    public function assessmentPlan()
    {
        return $this->belongsTo(AssessmentPlan::class);
    }
}
