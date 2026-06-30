<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_name',
        'slug',
        'description',
        'form_schema',
        'status',
    ];

    protected $casts = [
        'form_schema' => 'array',
    ];
}
