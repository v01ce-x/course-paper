<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $title
 * @property mixed $description
 * @property mixed $genre_id
 * @property mixed $author_id
 * @property mixed $img
 * @property mixed $updated_at
 * @property mixed $created_at
 */
#[Fillable(['title', 'description', 'img', 'genre_id', 'author_id'])]
class Book extends Model
{
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_books')
            ->withPivot(['is_favourite', 'is_read'])
            ->withTimestamps();
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function degreeDetails()
    {
        return $this->hasMany(DegreeDetail::class);
    }
}
