<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Country;
use App\Models\Location;

class Province extends Model
{
    //Atributs que es poden omplir de manera massiva
    protected $fillable = ['name', 'country_id'];

    protected $hidden = ['id'];

    //Funcions de relació amb altres models
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
