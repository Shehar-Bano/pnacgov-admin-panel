<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles;

    // protected $connection = 'assessor_mysql';
    protected $table = 'users'; // or whatever table

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // public function userDetail()
    // {
    //     return $this->hasMany(\App\Models\UserDetail::class);
    // }

    public function userDetail()
    {
        return $this->hasOne(UserDetail::class);
    }

    public function documentDetails()
    {
        return $this->hasMany(DocumentDetail::class);
    }

    public function documents()
    {
        return $this->hasManyThrough(Document::class, DocumentDetail::class, 'user_id', 'id', 'id', 'document_id');
    }


    public function applications()
    {
        return $this->hasMany(CertificationGeneral::class); // assuming foreign key: user_id
    }

    public function clientSatisfactions()
    {
        return $this->hasMany(ClientSatisfication::class);
    }
}
