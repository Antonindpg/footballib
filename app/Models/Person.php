<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Country;
use App\Models\Player;
use App\Models\Referee;

class Person extends Model
{
    //Atributs que es poden omplir de manera massiva
    protected $fillable = ['first_name', 'last_name', 'country_id'];

    protected $hidden = ['id'];

    //Funcions per a la relació amb altres models
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function player()
    {
        return $this->hasOne(Player::class);
    }
    public function referee()
    {
        return $this->hasOne(Referee::class);
    }
}
