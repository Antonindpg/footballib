<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Person;
use App\Models\Province;

class Country extends Model
{
    // Atributs assignables en masa
    protected $fillable = ['name'];

    protected $hidden = ['id'];

    //Funcions de relació amb altres models
    public function people()
    {
        return $this->hasMany(Person::class);
    }

    public function provinces()
    {
        return $this->hasMany(Province::class);
    }
}
