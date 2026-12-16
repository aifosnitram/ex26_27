<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'description',
        'status',
        'priority',
    ];

    protected $hidden = [
        'id',
    ]; 

    public function user()
    {
        return $this->hasOne(User::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }

    public function category()
    {
        return $this->hasOne(Category::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }
}
