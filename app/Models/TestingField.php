<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestingField extends Model
{
    use HasFactory;

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }
    public function subField()
    {
        return $this->belongsTo(SubField::class);
    }
}
