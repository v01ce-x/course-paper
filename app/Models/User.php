<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property mixed $FIO
 * @property mixed $role
 * @property mixed $email
 * @property mixed $password
 * @property mixed $phone
 * @property mixed $updated_at
 * @property mixed $created_at
 */
#[Fillable(['FIO', 'role', 'email', 'password', 'phone', 'updated_at', 'created_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function books()
    {
        return $this->belongsToMany(Book::class, 'user_books')
            ->withPivot(['is_favourite', 'is_read'])
            ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    protected function formattedPhone(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if (! $this->phone) {
                    return null;
                }

                $digits = preg_replace('/\D/', '', (string) $this->phone);

                if (strlen($digits) === 10) {
                    $digits = '7' . $digits;
                }

                if (strlen($digits) === 11 && in_array($digits[0], ['7', '8'], true)) {
                    return sprintf(
                        '+7 (%s) %s-%s-%s',
                        substr($digits, 1, 3),
                        substr($digits, 4, 3),
                        substr($digits, 7, 2),
                        substr($digits, 9, 2),
                    );
                }

                return (string) $this->phone;
            }
        );
    }
}
