<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $table = 'addresses';  // or your actual table name
    protected $primaryKey = 'id'; // your actual PK
    public $timestamps = false; // if no timestamps
     public $incrementing = true;

    // optionally add fillable fields
    protected $fillable = [
        'code',
        'street',
        'province_id',
        'district_id',
        'commune_id',
        'village_id'
    ];
     public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }
}
