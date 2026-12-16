<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
    ];
    protected $hidden = [
        'id',
    ];

    
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }

    public function incidents()
    {
        return $this->belongsToMany(Incident::class)->withPivot('description', 'status', 'priority')->withTimestamps();
    }
}
