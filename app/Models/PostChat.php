<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostChat extends Model
{
    protected $fillable = ['group_id', 'author_id', 'message', 'image'];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
