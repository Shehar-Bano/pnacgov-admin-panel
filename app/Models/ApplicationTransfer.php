<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_role', 'to_role', 'comment', 'certification_general_id', 'type', 'user_id'
    ];


    public function general()
    {
        return $this->belongsTo(CertificationGeneral::class);
    }
    public function user()
    {
        return $this->belongsTo(UserAccount::class);
    }

}
