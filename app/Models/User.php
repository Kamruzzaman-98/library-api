<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'address', 'member_code', 'avatar', 'status',])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function borrowRecords()
    {
        return $this->hasMany(BorrowRecord::class);
    }

    protected static function booted()
    {
        static::created(function ($user) {
            if (!$user->member_code) {
                $year = date('Y');
                $user->member_code = 'LIB-' . $year . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
                $user->saveQuietly();
            }
        });
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
