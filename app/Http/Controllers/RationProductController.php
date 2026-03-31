<?php

namespace App\Http\Controllers;

use App\Http\Requests\RationProduct\Create as CreateRequest;
use App\Http\Requests\RationProduct\Update as UpdateRequest;
use App\Http\Resources\RationProductResource;
use App\Repositories\Contracts\RationProductRepositoryInterface;
use Illuminate\Http\JsonResponse;

class RationProductController extends BaseController
{
    public function __construct(
        protected RationProductRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(RationProductResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $item = $this->repository->store($request->validated());

        return $this->successResponse(new RationProductResource($item), 'Ration product created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new RationProductResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $item = $this->repository->update($id, $request->validated());

        return $this->successResponse(new RationProductResource($item), 'Ration product updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Ration product deleted successfully');
    }
}
