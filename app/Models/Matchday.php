<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class Matchday extends Model
{
    protected $table = 'matchdays';

    //Atributs que es poden omplir de manera massiva
    protected $fillable = ['day_of_reference'];

    protected $hidden = ['id'];


    //Funcions de relació amb altres models
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
