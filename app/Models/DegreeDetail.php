<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property mixed $book_id
 * @property mixed $status
 * @property mixed $text
 * @property mixed $updated_at
 * @property mixed $created_at
 */
#[Fillable(['status', 'text', 'book_id'])]
class DegreeDetail extends Model
{
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
