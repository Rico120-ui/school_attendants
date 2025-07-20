<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    // If table name isn't 'villages', specify:
    // protected $table = 'villages';

    protected $fillable = [
        'name',
        'commune_id', // FK to commune if applicable
        // other fields as per your table
    ];

    // Relation to commune (if exists)
    public function commune()
    {
        return $this->belongsTo(Commune::class, 'commune_id', 'id');
    }

    // Relation to addresses (if needed)
    public function addresses()
    {
        return $this->hasMany(Address::class, 'village_id', 'id');
    }
}
