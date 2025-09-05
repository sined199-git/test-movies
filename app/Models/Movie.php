<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /** @use HasFactory<\Database\Factories\MovieFactory> */
    use HasFactory;

    public $fillable = [
        'title',
        'poster_url',
        'status'
    ];

    protected static function booted()
    {
        static::creating(function ($movie) {
            $movie->status = 'draft';
            if (empty($movie->poster_url)) {
                $movie->poster_url = 'posters/default_poster.jpg';
            }
        });
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }
}
