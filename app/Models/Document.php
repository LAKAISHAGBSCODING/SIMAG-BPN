<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = ['kind', 'filename', 'mime', 'size', 'content'];

    protected $hidden = ['content'];
}
