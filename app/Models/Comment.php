<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $guarded = [];

    public function song()
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
