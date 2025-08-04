<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserProfile extends Authenticatable
{
    use HasFactory;

    protected $table = 'user_profiles';
    protected $primaryKey = 'UserprofileID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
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
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function getRouteKeyName()
    {
        return 'UserprofileID';
    }

    // Relationship with UserType
    public function userType()
    {
        return $this->belongsTo(UserType::class, 'UsertypeID', 'UsertypeID');
    }

    // Relationship with Subject
    // In UserProfile.php
   public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'userprofile_subject', 'UserprofileID', 'SubjectID');
    }


   public function class()
    {
        return $this->belongsTo(ClassModel::class, 'ClassID', 'ClassID');
    }

    // Relationship with Address (updated)
    public function address()
    {
        return $this->belongsTo(Address::class, 'AddressID', 'AddressID');
    }

    // Relationship with User (if you have a separate users table)
    public function user()
    {
        return $this->belongsTo(User::class, 'UserprofileID', 'id');
    }
}