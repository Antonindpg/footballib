<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use App\Models\User;
use App\Models\Event;
use App\Models\Image;

class Comment extends Model
{
    use HasFactory;

    //Els camps que es poden omplir de forma massiva
    protected $fillable = ['comment', 'score', 'status', 'user_id', 'event_id',];

    protected $hidden = ['id'];

    //Funcions de relacionament amb altres models
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
