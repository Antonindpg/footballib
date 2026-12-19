<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Person;
use App\Models\Event;

class Referee extends Model
{
    use HasFactory;

    //Atributs que es poden omplir de manera massiva
    protected $fillable = ['person_id', 'shirt_number'];

    protected $hidden = ['id'];

    //Funcions per a la relació amb altres models
    function person()
    {
        return $this->belongsTo(Person::class);
    }

    function events()
    {
        return $this->belongsToMany(Event::class)->withPivot('created_at', 'updated_at');;
    }
}
