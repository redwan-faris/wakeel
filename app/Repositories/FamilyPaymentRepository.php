<?php

namespace App\Repositories;

use App\Models\FamilyPayment;
use App\Models\FamilyRation;
use App\Repositories\Contracts\FamilyPaymentRepositoryInterface;

class FamilyPaymentRepository extends BaseRepository implements FamilyPaymentRepositoryInterface
{
    protected function model(): string
    {
        return FamilyPayment::class;
    }

    public function store(array $data)
    {
        $payment = parent::store($data);
        $this->syncFamilyRation($payment->family_ration_id);
        return $payment;
    }

    public function destroy(string $id): bool
    {
        $payment = $this->show($id);
        $familyRationId = $payment->family_ration_id;
        $result = parent::destroy($id);
        $this->syncFamilyRation($familyRationId);
        return $result;
    }

    private function syncFamilyRation(string $familyRationId): void
    {
        $familyRation = FamilyRation::find($familyRationId);
        if (!$familyRation) return;

        $totalPaid = FamilyPayment::where('family_ration_id', $familyRationId)->sum('amount');
        $familyRation->update([
            'amount_paid' => $totalPaid,
            'due_amount'  => max(0, ($familyRation->total_cost ?? 0) - $totalPaid),
        ]);
    }
}
