<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class AuditLogService
{
    /**
     * Catat perubahan penting. Nilai sensitif tidak pernah disimpan.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function record(
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $actor = null
    ): ?AuditLog {
        try {
            return AuditLog::query()->create([
                'user_id' => $actor?->id ?? Auth::id(),
                'action' => $action,
                'auditable_type' => $model->getMorphClass(),
                'auditable_id' => $model->getKey(),
                'old_values' => $this->clean($oldValues),
                'new_values' => $this->clean($newValues),
                'ip_address' => request()?->ip(),
                'user_agent' => Str::limit((string) request()?->userAgent(), 255, ''),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private function clean(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $hidden = [
            'password',
            'password_confirmation',
            'remember_token',
            'token',
            '_token',
            'proof_path',
            'path',
        ];

        return collect(Arr::except($values, $hidden))
            ->map(function ($value) {
                if (is_string($value) && strlen($value) > 1000) {
                    return Str::limit($value, 1000);
                }

                return $value;
            })
            ->all();
    }
}
