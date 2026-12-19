<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Province;
use App\Models\Stadium;

class Location extends Model
{
    //Atributs que es poden omplir de manera massiva
    protected $fillable = ['name', 'province_id'];

    protected $hidden = ['id'];

    //Funcions de relació amb altres models
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function stadiums()
    {
        return $this->hasMany(Stadium::class);
    }
}
