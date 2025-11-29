<?php

namespace App\Repositories;

use App\Models\Person;
use App\Models\Like;
use App\Repositories\Contracts\PersonRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PersonRepository implements PersonRepositoryInterface
{
    public function getRecommendedPeople(int $personId, int $perPage = 10): LengthAwarePaginator
    {
        // Get IDs of people already liked/disliked by current person
        $excludedIds = Like::where('liker_id', $personId)->pluck('liked_id')->toArray();
        
        // Also exclude the current person themselves
        $excludedIds[] = $personId;

        return Person::whereNotIn('id', $excludedIds)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function likePerson(int $likerId, int $likedId): bool
    {
        return Like::updateOrCreate(
            [
                'liker_id' => $likerId,
                'liked_id' => $likedId,
            ],
            [
                'is_like' => true,
            ]
        ) ? true : false;
    }

    public function dislikePerson(int $likerId, int $likedId): bool
    {
        return Like::updateOrCreate(
            [
                'liker_id' => $likerId,
                'liked_id' => $likedId,
            ],
            [
                'is_like' => false,
            ]
        ) ? true : false;
    }

    public function getLikedPeople(int $personId): Collection
    {
        return Person::whereHas('likedBy', function ($query) use ($personId) {
            $query->where('liker_id', $personId)
                  ->where('is_like', true);
        })->get();
    }

    public function findById(int $id): ?Person
    {
        return Person::find($id);
    }

    public function hasReceivedLikesMoreThan(int $personId, int $count): bool
    {
        $totalLikes = $this->getTotalReceivedLikes($personId);
        return $totalLikes > $count;
    }

    public function getTotalReceivedLikes(int $personId): int
    {
        return Like::where('liked_id', $personId)
            ->where('is_like', true)
            ->count();
    }
}