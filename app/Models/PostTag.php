<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostTag extends Model
{
    public const CREATED_AT = null;

    public const UPDATED_AT = null;

    protected $table = 'post_tags';

    protected $fillable = ['post_id', 'tag_id'];
}
