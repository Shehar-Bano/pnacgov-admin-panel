<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentPlan extends Model
{
    use HasFactory;

     protected $fillable = [
        'cab_name',
        'assessment_type_id',
        'cab_cycle_id',
        'certification_general_id',
        'start_date',
        'end_date',
        'no_of_days',
    ];


    public function general()
    {
        // return $this->belongsTo(CertificationGeneral::class);
        return $this->belongsTo(CertificationGeneral::class, 'certification_general_id', 'id');
    }
    public function cabCycle()
    {
        return $this->belongsTo(CabCycle::class);
    }
    public function assessmentType()
    {
        return $this->belongsTo(AssessmentType::class);
    }

    public function latestTransfers()
    {
        // return $this->hasMany(ApplicationTransfer::class);
        return $this->hasOne(AssessmentTransfer::class)->latestOfMany();
    }
    public function transfers()
    {
        return $this->hasMany(AssessmentTransfer::class, 'assessment_plan_id');
    }

    public function assesssorUser()
    {
        return $this->hasMany(AssesssorUser::class, 'assessment_plan_id');
    }
}
