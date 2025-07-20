<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserType extends Model
{
    use HasFactory;

    protected $table = 'user_types';          // Your table name
    protected $primaryKey = 'UsertypeID';     // Your primary key
    public $incrementing = true;               // if it's auto-incrementing integer
    protected $keyType = 'int';                // type of primary key

    protected $fillable = [
        'Code',
        'Name',
    ];

    // Relationship (optional) - if you want to access user profiles from user type
    public function userProfiles()
    {
        return $this->hasMany(UserProfile::class, 'UsertypeID', 'UsertypeID');
    }
}
