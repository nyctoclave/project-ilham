<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Model\Factories\HasFactory;


class Book extends Model
{
    protected $table = 'books';

    protected $fillable =[
        'title',
        'author',
        'cover'
    ];
}