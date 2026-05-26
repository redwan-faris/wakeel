<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ration\Create as CreateRequest;
use App\Http\Requests\Ration\Update as UpdateRequest;
use App\Http\Resources\RationResource;
use App\Models\Family;
use App\Models\FamilyRation;
use App\Models\FamilyRationProduct;
use App\Models\Ration;
use App\Repositories\Contracts\RationRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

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

    public function distribute(Ration $ration): JsonResponse
    {
        // Load ration products (the specification: default_quantity per member, price_per_unit)
        $rationProducts = $ration->products()->get();

        if ($rationProducts->isEmpty()) {
            return $this->errorResponse('Ration has no products defined.', 422);
        }

        $families = Family::with('members')->get();

        if ($families->isEmpty()) {
            return $this->errorResponse('No families found.', 422);
        }

        // IDs of families already assigned to this ration
        $alreadyAssigned = FamilyRation::where('ration_id', $ration->id)
            ->pluck('family_id')
            ->flip();

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($families, $ration, $rationProducts, $alreadyAssigned, &$created, &$skipped) {
            foreach ($families as $family) {
                if (isset($alreadyAssigned[$family->id])) {
                    $skipped++;
                    continue;
                }

                $memberCount = $family->members->count();
                // Treat families with no members as 1 to still distribute
                $effectiveCount = max($memberCount, 1);

                $totalCost = 0;

                $familyRation = FamilyRation::create([
                    'family_id'   => $family->id,
                    'ration_id'   => $ration->id,
                    'assigned_at' => now(),
                    'received'    => false,
                    'total_cost'  => 0,
                    'amount_paid' => 0,
                    'due_amount'  => 0,
                ]);

                foreach ($rationProducts as $rp) {
                    $quantity = $rp->default_quantity * $effectiveCount;
                    $totalCost += $quantity * $rp->price_per_unit;

                    FamilyRationProduct::create([
                        'family_ration_id' => $familyRation->id,
                        'product_id'       => $rp->product_id,
                        'quantity'         => $quantity,
                    ]);
                }

                $familyRation->update([
                    'total_cost' => $totalCost,
                    'due_amount' => $totalCost,
                ]);

                $created++;
            }
        });

        return $this->successResponse([
            'distributed' => $created,
            'skipped'     => $skipped,
        ], "Distributed to {$created} families. {$skipped} already assigned.");
    }
}
