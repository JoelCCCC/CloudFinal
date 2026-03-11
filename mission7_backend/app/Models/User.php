<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    // ... inside the User class

public function budgets()
{
    return $this->hasMany(Budget::class);
}

public function transactions()
{
    return $this->hasMany(Transaction::class);
}
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

        protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime', // Add this line
    ];

        protected function formattedId(): Attribute
    {
        return Attribute::make(
            get: fn () => '#' . str_pad($this->id, 4, '0', STR_PAD_LEFT)
        );
    }

        protected function status(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->last_login_at && $this->last_login_at->isAfter(now()->subDays(30))) {
                    return 'Active';
                }
                return 'Inactive';
            }
        );
    }
}

