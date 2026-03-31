<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\Create as CreateUserRequest;
use App\Http\Requests\User\Update as UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;

class UserController extends BaseController
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(UserResource::collection($this->userRepository->index()));
    }

    public function store(CreateUserRequest $request): JsonResponse
    {
        $user = $this->userRepository->store($request->validated());

        return $this->successResponse(new UserResource($user), 'User created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new UserResource($this->userRepository->show($id)));
    }

    public function update(UpdateUserRequest $request, string $id): JsonResponse
    {
        $user = $this->userRepository->update($id, $request->validated());

        return $this->successResponse(new UserResource($user), 'User updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->userRepository->destroy($id);

        return $this->successResponse(null, 'User deleted successfully');
    }
}
