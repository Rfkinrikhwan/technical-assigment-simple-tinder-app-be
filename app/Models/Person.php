<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    protected $table = 'people';

    protected $fillable = [
        'name',
        'age',
        'pictures',
        'location',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'pictures' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get people who this person has liked
     */
    public function liked()
    {
        return $this->belongsToMany(Person::class, 'likes', 'liker_id', 'liked_id')
            ->withTimestamps()
            ->withPivot('is_like');
    }

    /**
     * Get people who liked this person
     */
    public function likedBy()
    {
        return $this->belongsToMany(Person::class, 'likes', 'liked_id', 'liker_id')
            ->withTimestamps()
            ->withPivot('is_like');
    }

    /**
     * Count how many likes this person has received
     */
    public function likesCount()
    {
        return $this->likedBy()->wherePivot('is_like', true)->count();
    }
}