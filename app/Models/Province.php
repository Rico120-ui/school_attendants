<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = [
        'name',    // Assuming your provinces table has a 'name' column
        // add other fields as needed
    ];

    // Relationship: a Province has many Addresses
    public function addresses()
    {
        return $this->hasMany(Address::class, 'province_id', 'id');
    }
}
