<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LikePersonRequest;
use App\Http\Requests\DislikePersonRequest;
use App\Http\Resources\PersonResource;
use App\Services\PersonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     title="Tinder App API",
 *     version="1.0.0",
 *     description="API Documentation for Tinder Clone Application",
 *     @OA\Contact(
 *         email="support@tinderapp.com"
 *     )
 * )
 * 
 *  * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 * 
 * @OA\Server(
 *     url="http://tinder-clone-be.test",
 *     description="Local Development Server"
 * )
 * 
 * @OA\Server(
 *     url="https://api.tinderapp.com",
 *     description="Production Server"
 * )
 */
class PersonController extends Controller
{
    protected $personService;

    public function __construct(PersonService $personService)
    {
        $this->personService = $personService;
    }

    /**
     * @OA\Get(
     *     path="/api/people/recommended",
     *     summary="Get recommended people",
     *     description="Get list of recommended people for swiping with pagination",
     *     operationId="getRecommendedPeople",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="person_id",
     *         in="query",
     *         description="Current person ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of results per page",
     *         required=false,
     *         @OA\Schema(type="integer", example=10, minimum=1, maximum=50)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="John Doe"),
     *                     @OA\Property(property="age", type="integer", example=25),
     *                     @OA\Property(
     *                         property="pictures",
     *                         type="array",
     *                         @OA\Items(type="string", example="https://example.com/photo.jpg")
     *                     ),
     *                     @OA\Property(property="location", type="string", example="Jakarta"),
     *                     @OA\Property(property="latitude", type="number", format="float", example=-6.2088),
     *                     @OA\Property(property="longitude", type="number", format="float", example=106.8456)
     *                 )
     *             ),
     *             @OA\Property(
     *                 property="meta",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer", example=1),
     *                 @OA\Property(property="last_page", type="integer", example=5),
     *                 @OA\Property(property="per_page", type="integer", example=10),
     *                 @OA\Property(property="total", type="integer", example=50)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function recommended(Request $request): JsonResponse
    {
        $request->validate([
            'person_id' => 'required|integer|exists:people,id',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $personId = $request->input('person_id');
        $perPage = $request->input('per_page', 10);

        $people = $this->personService->getRecommendedPeople($personId, $perPage);

        return response()->json([
            'success' => true,
            'data' => PersonResource::collection($people),
            'meta' => [
                'current_page' => $people->currentPage(),
                'last_page' => $people->lastPage(),
                'per_page' => $people->perPage(),
                'total' => $people->total(),
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/people/like",
     *     summary="Like a person",
     *     description="Like a person by their ID",
     *     operationId="likePerson",
     *     tags={"People"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"liker_id","liked_id"},
     *             @OA\Property(property="liker_id", type="integer", example=1, description="ID of person doing the like"),
     *             @OA\Property(property="liked_id", type="integer", example=2, description="ID of person being liked")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Person liked successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Person liked successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="You cannot like yourself")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function like(LikePersonRequest $request): JsonResponse
    {
        $result = $this->personService->likePerson(
            $request->input('liker_id'),
            $request->input('liked_id')
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Post(
     *     path="/api/people/dislike",
     *     summary="Dislike a person",
     *     description="Dislike a person by their ID",
     *     operationId="dislikePerson",
     *     tags={"People"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"liker_id","disliked_id"},
     *             @OA\Property(property="liker_id", type="integer", example=1, description="ID of person doing the dislike"),
     *             @OA\Property(property="disliked_id", type="integer", example=2, description="ID of person being disliked")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Person disliked successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Person disliked successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="You cannot dislike yourself")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function dislike(DislikePersonRequest $request): JsonResponse
    {
        $result = $this->personService->dislikePerson(
            $request->input('liker_id'),
            $request->input('disliked_id')
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Get(
     *     path="/api/people/liked",
     *     summary="Get liked people list",
     *     description="Get list of people that a person has liked",
     *     operationId="getLikedPeople",
     *     tags={"People"},
     *     @OA\Parameter(
     *         name="person_id",
     *         in="query",
     *         description="Person ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=2),
     *                     @OA\Property(property="name", type="string", example="Jane Smith"),
     *                     @OA\Property(property="age", type="integer", example=28),
     *                     @OA\Property(
     *                         property="pictures",
     *                         type="array",
     *                         @OA\Items(type="string", example="https://example.com/photo.jpg")
     *                     ),
     *                     @OA\Property(property="location", type="string", example="Bandung")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function liked(Request $request): JsonResponse
    {
        $request->validate([
            'person_id' => 'required|integer|exists:people,id',
        ]);

        $personId = $request->input('person_id');
        $likedPeople = $this->personService->getLikedPeople($personId);

        return response()->json([
            'success' => true,
            'data' => PersonResource::collection($likedPeople),
        ]);
    }
}