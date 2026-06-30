<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IafMd1622000 extends Model
{
    use HasFactory;
    protected $fillable = [
        'description',
        'cluster_id',
        'category_id',
        'sub_category_id',
    ];
    public function cluster()
    {
        return $this->belongsTo(Cluster22000::class, 'cluster_id');
    }
    public function category()
    {
        return $this->belongsTo(Category22000::class, 'category_id');
    }
    public function subCategory()
    {
        return $this->belongsTo(SubCategory22000::class, 'sub_category_id');
    }
}
