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

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }
}
