<?php

namespace App\Http\Controllers;

use App\Http\Requests\RationBuyback\Create as CreateRequest;
use App\Http\Requests\RationBuyback\Update as UpdateRequest;
use App\Http\Resources\RationBuybackResource;
use App\Repositories\Contracts\RationBuybackRepositoryInterface;
use Illuminate\Http\JsonResponse;

class RationBuybackController extends BaseController
{
    public function __construct(
        protected RationBuybackRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(RationBuybackResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $buyback = $this->repository->store($request->validated());

        return $this->successResponse(new RationBuybackResource($buyback), 'Buyback created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new RationBuybackResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $buyback = $this->repository->update($id, $request->validated());

        return $this->successResponse(new RationBuybackResource($buyback), 'Buyback updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Buyback deleted successfully');
    }
}
