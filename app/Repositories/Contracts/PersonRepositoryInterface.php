<?php

namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Person;
use Illuminate\Support\Collection;

interface PersonRepositoryInterface
{
    /**
     * Get recommended people with pagination
     * Exclude people already liked/disliked by the current person
     */
    public function getRecommendedPeople(int $personId, int $perPage = 10): LengthAwarePaginator;

    /**
     * Like a person
     */
    public function likePerson(int $likerId, int $likedId): bool;

    /**
     * Dislike a person
     */
    public function dislikePerson(int $likerId, int $likedId): bool;

    /**
     * Get list of people who liked by a person
     */
    public function getLikedPeople(int $personId): Collection;

    /**
     * Find person by ID
     */
    public function findById(int $id): ?Person;

    /**
     * Check if person has received more than specified likes
     */
    public function hasReceivedLikesMoreThan(int $personId, int $count): bool;

    /**
     * Get person's total received likes
     */
    public function getTotalReceivedLikes(int $personId): int;
}
