<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamilyMember\Create as CreateRequest;
use App\Http\Requests\FamilyMember\Update as UpdateRequest;
use App\Http\Resources\FamilyMemberResource;
use App\Repositories\Contracts\FamilyMemberRepositoryInterface;
use Illuminate\Http\JsonResponse;

class FamilyMemberController extends BaseController
{
    public function __construct(
        protected FamilyMemberRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(FamilyMemberResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $member = $this->repository->store($request->validated());

        return $this->successResponse(new FamilyMemberResource($member), 'Family member created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new FamilyMemberResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $member = $this->repository->update($id, $request->validated());

        return $this->successResponse(new FamilyMemberResource($member), 'Family member updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Family member deleted successfully');
    }
}
