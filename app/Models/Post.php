<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'group_id',
        // 'user_id', // Hapus jika tidak dipakai
    ];

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function tags() {
        return $this->belongsToMany(Tag::class);
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
public function likes()
{
    return $this->hasMany(PostLike::class);
}
public function saves()
{
    return $this->hasMany(PostSave::class);
}
public function likedBy($userId)
{
    return $this->likes()->where('user_id', $userId)->exists();
}
public function savedBy($userId)
{
    return $this->saves()->where('user_id', $userId)->exists();
}
public function group()
{
    return $this->belongsTo(Group::class);
}

public static function getPostsByGroup($groupId)
{
    return self::where('group_id', $groupId)->latest()->get();
}

}

