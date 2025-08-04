<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user_profiles';
    protected $primaryKey = 'UserprofileID';
    public $incrementing = true;
    protected $keyType = 'int';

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'dob' => 'date',
        'password' => 'hashed',
    ];

    // Relationship with UserType
    public function userType()
    {
        return $this->belongsTo(UserType::class, 'UsertypeID', 'UsertypeID');
    }

    // Relationship with Class
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'ClassID', 'ClassID');
    }

    // Relationship with Subject
   public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'userprofile_subject', 'UserprofileID', 'SubjectID');
    }

    // Relationship with Address (updated)
    public function address()
    {
        return $this->belongsTo(Address::class, 'AddressID', 'AddressID');
    }

    // If you have a separate user_profiles table (remove if not needed)
    public function userProfile()
    {
        return $this->hasOne(UserProfile::class, 'UserprofileID', 'UserprofileID');
    }
}