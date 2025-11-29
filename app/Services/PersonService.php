<?php

namespace App\Services;

use App\Repositories\Contracts\PersonRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PersonService
{
    protected $personRepository;

    public function __construct(PersonRepositoryInterface $personRepository)
    {
        $this->personRepository = $personRepository;
    }

    /**
     * Get recommended people for swiping
     */
    public function getRecommendedPeople(int $personId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->personRepository->getRecommendedPeople($personId, $perPage);
    }

    /**
     * Like a person
     */
    public function likePerson(int $likerId, int $likedId): array
    {
        if ($likerId === $likedId) {
            return [
                'success' => false,
                'message' => 'You cannot like yourself'
            ];
        }

        $liked = $this->personRepository->findById($likedId);
        if (!$liked) {
            return [
                'success' => false,
                'message' => 'Person not found'
            ];
        }

        $result = $this->personRepository->likePerson($likerId, $likedId);

        return [
            'success' => $result,
            'message' => $result ? 'Person liked successfully' : 'Failed to like person'
        ];
    }

    /**
     * Dislike a person
     */
    public function dislikePerson(int $likerId, int $likedId): array
    {
        if ($likerId === $likedId) {
            return [
                'success' => false,
                'message' => 'You cannot dislike yourself'
            ];
        }

        $disliked = $this->personRepository->findById($likedId);
        if (!$disliked) {
            return [
                'success' => false,
                'message' => 'Person not found'
            ];
        }

        $result = $this->personRepository->dislikePerson($likerId, $likedId);

        return [
            'success' => $result,
            'message' => $result ? 'Person disliked successfully' : 'Failed to dislike person'
        ];
    }

    /**
     * Get list of liked people
     */
    public function getLikedPeople(int $personId): Collection
    {
        return $this->personRepository->getLikedPeople($personId);
    }
}
