<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes'; // your actual table name
    protected $primaryKey = 'ClassID'; // your primary key column
    public $timestamps = false; // if your table doesn't have created_at/updated_at

    protected $fillable = [
        'ClassID',
        'Code', 
        'Name',
        'Description',
        'created_at',
        'updated_at'
    ];
}
