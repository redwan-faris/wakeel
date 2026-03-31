<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductExpense\Create as CreateRequest;
use App\Http\Requests\ProductExpense\Update as UpdateRequest;
use App\Http\Resources\ProductExpenseResource;
use App\Repositories\Contracts\ProductExpenseRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ProductExpenseController extends BaseController
{
    public function __construct(
        protected ProductExpenseRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(ProductExpenseResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $expense = $this->repository->store($request->validated());

        return $this->successResponse(new ProductExpenseResource($expense), 'Product expense created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new ProductExpenseResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $expense = $this->repository->update($id, $request->validated());

        return $this->successResponse(new ProductExpenseResource($expense), 'Product expense updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Product expense deleted successfully');
    }
}
