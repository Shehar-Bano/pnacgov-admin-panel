<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificationGeneral extends Model
{
    use HasFactory;
    protected $fillable = [
        'status',
        'accreditation_status',
        'message',
        'scheme',
        'cab_name',
        'address',
        'telephone',
        'email',
        'ntn_ftn',
        'website',
        'city',
        'country',
        'postal_code',
        'category',
        'user_id',
    ];

    public function declaration()
    {
        return $this->hasOne(CertificationDeclaration::class, 'certification_general_id');
    }

    public function latestTransfers()
    {
        return $this->hasOne(ApplicationTransfer::class)->latestOfMany();
    }
    public function transfers()
    {
        return $this->hasMany(ApplicationTransfer::class);
    }

    public function applicationStatus()
    {
        return $this->hasOne(ApplicationStatus::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function labApplication()
    {
        return $this->hasOne(ApplicationForLab::class, 'certification_general_id');
    }

}
