<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Location;
use App\Models\Team;

class Stadium extends Model
{
    //Atributs que es poden omplir de manera massiva
    protected $fillable = ['name', 'address', 'location_id'];

    protected $hidden = ['id'];

    //Funcions de relació amb altres models
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}
