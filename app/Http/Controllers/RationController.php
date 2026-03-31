<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ration\Create as CreateRequest;
use App\Http\Requests\Ration\Update as UpdateRequest;
use App\Http\Resources\RationResource;
use App\Repositories\Contracts\RationRepositoryInterface;
use Illuminate\Http\JsonResponse;

class RationController extends BaseController
{
    public function __construct(
        protected RationRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(RationResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $ration = $this->repository->store($request->validated());

        return $this->successResponse(new RationResource($ration), 'Ration created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new RationResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $ration = $this->repository->update($id, $request->validated());

        return $this->successResponse(new RationResource($ration), 'Ration updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Ration deleted successfully');
    }
}
