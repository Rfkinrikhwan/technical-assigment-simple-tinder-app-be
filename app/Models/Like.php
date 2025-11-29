<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'liker_id',
        'liked_id',
        'is_like',
    ];

    protected $casts = [
        'is_like' => 'boolean',
    ];

    /**
     * Get the person who did the liking
     */
    public function liker()
    {
        return $this->belongsTo(Person::class, 'liker_id');
    }

    /**
     * Get the person who was liked
     */
    public function liked()
    {
        return $this->belongsTo(Person::class, 'liked_id');
    }
}
