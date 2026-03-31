<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamilyRation\Create as CreateRequest;
use App\Http\Requests\FamilyRation\Update as UpdateRequest;
use App\Http\Resources\FamilyRationResource;
use App\Repositories\Contracts\FamilyRationRepositoryInterface;
use Illuminate\Http\JsonResponse;

class FamilyRationController extends BaseController
{
    public function __construct(
        protected FamilyRationRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(FamilyRationResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $item = $this->repository->store($request->validated());

        return $this->successResponse(new FamilyRationResource($item), 'Family ration created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new FamilyRationResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $item = $this->repository->update($id, $request->validated());

        return $this->successResponse(new FamilyRationResource($item), 'Family ration updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Family ration deleted successfully');
    }
}
