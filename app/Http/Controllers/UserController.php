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
        $users = $this->userRepository->index();

        return $this->successResponse(UserResource::collection($users));
    }

    public function store(CreateUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);

        $user = $this->userRepository->store($data);

        return $this->successResponse(new UserResource($user), 'User created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->userRepository->show($id);

        return $this->successResponse(new UserResource($user));
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $user = $this->userRepository->update($id, $data);

        return $this->successResponse(new UserResource($user), 'User updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->userRepository->destroy($id);

        return $this->successResponse(null, 'User deleted successfully');
    }
}
