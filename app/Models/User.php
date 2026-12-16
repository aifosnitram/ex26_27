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
use Illuminate\Database\Eloquent\Casts\Attribute;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'lastname',
        'email',
        'password',
        'dni',
        'phone',
        'email_verified_at',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
        'password',
        'remember_token',
    ];

    public function first_name(): Attribute
    {
        return Attribute::make(
            get: function ($value) { return ($value); },
            set: function ($value) { return strtoupper($value); }  // Guarda el títol en minúscules
        );
    }

    public function last_name(): Attribute
    {
        return Attribute::make(
            get: function ($value) { return ($value); },
            set: function ($value) { return strtoupper($value); }  // Guarda el títol en minúscules
        );
    }

    public function email(): Attribute
    {
        return Attribute::make(
            get: function ($value) { return ($value); },
            set: function ($value) { return strtolower($value); }  // Guarda el títol en minúscules
        );
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }

    public function incidents()
    {
        return $this->belongsToMany(Incident::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }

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
}
