<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $genre
 */
#[Fillable(['genre'])]
class Genre extends Model
{
    public $timestamps = false;

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
