<?php

namespace App\Http\Controllers;

use App\Http\Requests\Family\Create as CreateRequest;
use App\Http\Requests\Family\Update as UpdateRequest;
use App\Http\Resources\FamilyResource;
use App\Repositories\Contracts\FamilyRepositoryInterface;
use Illuminate\Http\JsonResponse;

class FamilyController extends BaseController
{
    public function __construct(
        protected FamilyRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(FamilyResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $family = $this->repository->store($request->validated());

        return $this->successResponse(new FamilyResource($family), 'Family created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new FamilyResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $family = $this->repository->update($id, $request->validated());

        return $this->successResponse(new FamilyResource($family), 'Family updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Family deleted successfully');
    }
}
