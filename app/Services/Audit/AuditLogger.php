<?php

namespace App\Services\Audit;

use App\Models\AdminUser;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuditLogger
{
    public function record(
        string $action,
        ?Model $subject = null,
        array $payload = [],
        ?AdminUser $admin = null,
        ?string $ipAddress = null,
    ): AuditLog {
        $admin     ??= $this->currentAdmin();
        $ipAddress ??= request()?->ip();

        $log = AuditLog::create([
            'admin_id'     => $admin?->id,
            'action'       => $action,
            'subject_type' => $subject !== null ? class_basename($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'payload'      => $payload === [] ? null : $payload,
            'ip_address'   => $ipAddress,
            'created_at'   => now(),
        ]);

        Log::channel('audit')->info($action, [
            'admin_id'   => $admin?->id,
            'subject'    => $subject !== null ? class_basename($subject) . '#' . $subject->getKey() : null,
            'payload'    => $payload,
            'ip_address' => $ipAddress,
        ]);

        return $log;
    }

    private function currentAdmin(): ?AdminUser
    {
        $admin = Auth::guard('admin')->user();

        return $admin instanceof AdminUser ? $admin : null;
    }
}
