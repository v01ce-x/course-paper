<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $user_id
 * @property mixed $book_id
 * @property mixed $rating
 * @property mixed $text
 * @property mixed $updated_at
 * @property mixed $created_at
 */
#[Fillable(['user_id', 'book_id', 'rating', 'text'])]
class Review extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
