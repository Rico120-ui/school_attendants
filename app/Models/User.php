<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Specify the actual table name
    protected $table = 'user_profiles';

    // Specify your primary key if not 'id'
    protected $primaryKey = 'UserprofileID';

    // If your primary key is not auto-incrementing integer, add:
    // public $incrementing = false;
    // protected $keyType = 'string';  // only if primary key is string

    // Specify which columns are fillable (match your columns)
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'password',
        'UsertypeID',
        'ClassID',
        'SubjectID',
        'AddressID',
        'phone',
        'gender',
        'dob',
        'session',
        'photo',
    ];

    // Hide sensitive attributes
    protected $hidden = [
        'password',
        'remember_token',  // if you use remember token
    ];

    // Casts for attribute types
    protected $casts = [
        'dob' => 'date',
        'password' => 'hashed',
        // add other casts if needed
    ];
    public function userProfile()
    {
        return $this->hasOne(UserProfile::class, 'UserID', 'id');
    }
    public function address()
    {
        return $this->belongsTo(Address::class, 'AddressID', 'id');
    }
}
