<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\Create as CreateRequest;
use App\Http\Requests\Product\Update as UpdateRequest;
use App\Http\Resources\ProductResource;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ProductController extends BaseController
{
    public function __construct(
        protected ProductRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(ProductResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $product = $this->repository->store($request->validated());

        return $this->successResponse(new ProductResource($product), 'Product created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new ProductResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $product = $this->repository->update($id, $request->validated());

        return $this->successResponse(new ProductResource($product), 'Product updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Product deleted successfully');
    }
}
