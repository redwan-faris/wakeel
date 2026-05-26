<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityObserver
{
    public function created(Model $model): void
    {
        $this->log($model, 'created', $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $changes = [];
        foreach ($model->getChanges() as $key => $new) {
            if (in_array($key, ['updated_at'])) {
                continue;
            }
            $changes[$key] = [
                'old' => $model->getOriginal($key),
                'new' => $new,
            ];
        }

        if (empty($changes)) {
            return;
        }

        $this->log($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        $this->log($model, 'deleted', $model->getOriginal());
    }

    private function log(Model $model, string $action, array $changes): void
    {
        ActivityLog::create([
            'user_id'       => null,
            'action'        => $action,
            'subject_type'  => class_basename($model),
            'subject_id'    => $model->getKey(),
            'subject_label' => $this->labelFor($model),
            'changes'       => $changes,
            'ip_address'    => request()->ip(),
        ]);
    }

    private function labelFor(Model $model): ?string
    {
        $base = class_basename($model);

        return match ($base) {
            'Family'        => $model->name,
            'FamilyMember'  => $model->name,
            'FamilyPayment' => isset($model->amount) ? (string) $model->amount : null,
            default         => null,
        };
    }
}
