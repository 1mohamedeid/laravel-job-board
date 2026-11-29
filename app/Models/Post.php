<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['tilte', 'body', 'published', 'author'];
    protected $guarded = ['id'];
}
