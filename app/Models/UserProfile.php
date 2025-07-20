<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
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

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function getRouteKeyName()
    {
        return 'UserprofileID';
    }

    // Example relationships
    public function userType()
    {
        return $this->belongsTo(UserType::class, 'UsertypeID', 'UsertypeID');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'SubjectID', 'SubjectID');
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'ClassID', 'ClassID');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'AddressID', 'id');
    }
}
