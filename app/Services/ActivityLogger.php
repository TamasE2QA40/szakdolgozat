<?php
namespace App\Services;

use App\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogger
{
    public function log(string $action, ?Model $subject = null, array $meta = [], ?int $actorId = null, ?Request $request = null): AdminActivityLog
    {
        $request ??= request();

        return AdminActivityLog::create([
            'actor_id' => $actorId ?? optional(auth()->user())->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'meta' => $meta ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => substr((string) $request?->userAgent(), 0, 2000),
        ]);
    }
}
