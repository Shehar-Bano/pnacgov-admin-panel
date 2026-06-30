<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    public function details()
    {
        return $this->hasMany(DocumentDetail::class, 'document_id');
    }
}
