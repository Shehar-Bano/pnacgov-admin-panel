<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificationDeclaration extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_fee',
        'category',
        'status',
        'user_id',
        'certification_general_id',
    ];
}
