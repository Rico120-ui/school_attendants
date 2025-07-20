<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    // Table name if different from "communes"
    // protected $table = 'communes';

    // Specify fillable fields if needed
    protected $fillable = [
        'name',
        'district_id', // if there's a foreign key to district
        // add other fields as per your table
    ];

    // Relation: Commune belongs to District
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    // Relation: Commune has many Addresses (if applicable)
    public function addresses()
    {
        return $this->hasMany(Address::class, 'commune_id', 'id');
    }
}
