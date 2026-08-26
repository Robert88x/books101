<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'cover_image',
        'category',
    ];
}
