<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    // Mencatat ketika data baru dibuat
    public function created(Model $model): void
    {
        $this->record(
            $model,
            'create',
            null,
            $model->getAttributes()
        );
    }

    // Mencatat ketika data diperbarui
    public function updated(Model $model): void
    {
        $this->record(
            $model,
            'update',
            $model->getOriginal(),
            $model->getAttributes()
        );
    }

    // Mencatat ketika data dihapus
    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'delete',
            $model->getOriginal(),
            null
        );
    }

    // Menyimpan aktivitas ke tabel audit_logs
    private function record(
        Model $model,
        string $action,
        ?array $oldValues,
        ?array $newValues
    ): void {
        $user = Auth::user();

               // Pastikan pengguna adalah Admin studio atau Super Admin
                $user = Auth::user();

        // Hanya catat aktivitas Admin studio atau Super Admin
        if (! $user instanceof User || ! ($user->isAdmin() || $user->isSuperAdmin())) {
            return;
        }

        // Hindari mencatat tabel audit_logs sendiri
        if ($model instanceof AuditLog) {
            return;
        }

        // Data sensitif yang tidak boleh dicatat
        $sensitiveFields = [
            'password',
            'remember_token',
            'two_factor_secret',
            'two_factor_recovery_codes',
            'account_number',
        ];

        // Hapus data sensitif dari data lama
        if ($oldValues !== null) {
            $oldValues = array_diff_key(
                $oldValues,
                array_flip($sensitiveFields)
            );
        }

        // Hapus data sensitif dari data baru
        if ($newValues !== null) {
            $newValues = array_diff_key(
                $newValues,
                array_flip($sensitiveFields)
            );
        }

        // Simpan aktivitas Admin
        AuditLog::create([
            'user_id' => $user->id,
            'studio_id' => $user->studio_id,
            'action' => $action,
            'module' => $model->getTable(),
            'record_id' => $model->getKey(),
            'description' => ucfirst($action)
                . ' data pada tabel '
                . $model->getTable(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
        ]);
    }
}
