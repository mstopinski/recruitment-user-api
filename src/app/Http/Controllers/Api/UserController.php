<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkWelcomeEmailRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {}

    public function index(): JsonResponse
    {
        $paginator = $this->userService->getAllUsers();

        return $this->successResponse([
            'items' => UserResource::collection($paginator),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ], 'Users retrieved successfully.');
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser($request->validated());

        return $this->successResponse(
            new UserResource($user),
            'User created successfully.',
            201
        );
    }

    public function show(User $user): JsonResponse
    {
        $user->load('emails');

        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully.'
        );
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user = $this->userService->updateUser($user, $request->validated());

        return $this->successResponse(
            new UserResource($user),
            'User updated successfully.'
        );
    }

    public function destroy(User $user): JsonResponse
    {
        $this->userService->deleteUser($user);

        return $this->successResponse(null, 'User deleted successfully.');
    }

    public function sendWelcomeEmail(User $user): JsonResponse
    {
        $count = $this->userService->sendWelcomeEmail($user);

        return $this->successResponse(
            ['emails_queued' => $count],
            'Welcome email queued for all user email addresses.'
        );
    }

    public function sendBulkWelcomeEmail(BulkWelcomeEmailRequest $request): JsonResponse
    {
        $results = $this->userService->sendBulkWelcomeEmail($request->validated('user_ids'));

        return $this->successResponse($results, 'Bulk welcome emails queued.');
    }
}
