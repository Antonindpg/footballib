<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Comment;

class Image extends Model
{
    use HasFactory;

    //Els camps que es poden omplir de forma massiva
    protected $fillable = ['url', 'comment_id'];

    protected $hidden = ['id'];

    //Funcio de relacio
    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
