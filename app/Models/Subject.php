<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $table = 'subjects'; // or your actual table name
    protected $primaryKey = 'SubjectID'; // if different from `id`

    // Add fillable or guarded attributes if necessary
   protected $fillable = [
        'SubjectID',
        'Code', 
        'Name',
        'Description',
        'created_at',
        'updated_at'
    ];
   public function userProfiles()
    {
        // specify exact pivot table name
        return $this->belongsToMany(UserProfile::class, 'userprofile_subject', 'SubjectID', 'UserprofileID');
    }
}
