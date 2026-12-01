<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $first_name
 * @property mixed $last_name
 * @property mixed $middle_name
 */
#[Fillable(['first_name', 'last_name', 'middle_name'])]
class Author extends Model
{
    public $timestamps = false;

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
