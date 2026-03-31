<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamilyRationProduct\Create as CreateRequest;
use App\Http\Requests\FamilyRationProduct\Update as UpdateRequest;
use App\Http\Resources\FamilyRationProductResource;
use App\Repositories\Contracts\FamilyRationProductRepositoryInterface;
use Illuminate\Http\JsonResponse;

class FamilyRationProductController extends BaseController
{
    public function __construct(
        protected FamilyRationProductRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(FamilyRationProductResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $item = $this->repository->store($request->validated());

        return $this->successResponse(new FamilyRationProductResource($item), 'Family ration product created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new FamilyRationProductResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $item = $this->repository->update($id, $request->validated());

        return $this->successResponse(new FamilyRationProductResource($item), 'Family ration product updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Family ration product deleted successfully');
    }
}
