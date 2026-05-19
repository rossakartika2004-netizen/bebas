<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'published_year',
        'stock',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
