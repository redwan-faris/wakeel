<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamilyPayment\Create as CreateRequest;
use App\Http\Requests\FamilyPayment\Update as UpdateRequest;
use App\Http\Resources\FamilyPaymentResource;
use App\Repositories\Contracts\FamilyPaymentRepositoryInterface;
use Illuminate\Http\JsonResponse;

class FamilyPaymentController extends BaseController
{
    public function __construct(
        protected FamilyPaymentRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        return $this->successResponse(FamilyPaymentResource::collection($this->repository->index()));
    }

    public function store(CreateRequest $request): JsonResponse
    {
        $payment = $this->repository->store($request->validated());

        return $this->successResponse(new FamilyPaymentResource($payment), 'Payment created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->successResponse(new FamilyPaymentResource($this->repository->show($id)));
    }

    public function update(UpdateRequest $request, string $id): JsonResponse
    {
        $payment = $this->repository->update($id, $request->validated());

        return $this->successResponse(new FamilyPaymentResource($payment), 'Payment updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->repository->destroy($id);

        return $this->successResponse(null, 'Payment deleted successfully');
    }
}
