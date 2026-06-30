<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageToCab extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_account_id', 'subject', 'message', 'date'
    ];

    public function userAccount()
    {
        return $this->belongsTo(UserAccount::class);
    }
}
