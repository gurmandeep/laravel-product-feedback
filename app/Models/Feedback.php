<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = ['title', 'description', 'category_id', 'user_id'];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
