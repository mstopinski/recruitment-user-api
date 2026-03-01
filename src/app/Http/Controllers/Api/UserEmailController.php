<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmailRequest;
use App\Http\Resources\EmailResource;
use App\Models\Email;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\JsonResponse;

class UserEmailController extends Controller
{
    public function __construct(
        private readonly EmailService $emailService
    ) {}

    public function index(User $user): JsonResponse
    {
        $emails = $this->emailService->getUserEmails($user);

        return $this->successResponse(
            EmailResource::collection($emails),
            'Emails retrieved successfully.'
        );
    }

    public function store(StoreEmailRequest $request, User $user): JsonResponse
    {
        $email = $this->emailService->addEmail($user, $request->validated('email'));

        return $this->successResponse(
            new EmailResource($email),
            'Email added successfully.',
            201
        );
    }

    public function destroy(User $user, Email $email): JsonResponse
    {
        $this->emailService->deleteEmail($email);

        return $this->successResponse(null, 'Email deleted successfully.');
    }
}
