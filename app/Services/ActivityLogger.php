<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Pencatat Audit Log. Panggil SETELAH aksi berhasil, supaya transaksi
 * yang gagal tidak ikut tercatat.
 *
 *   ActivityLogger::log('CREATE', 'Course', $course->id, 'Menambahkan Course ...');
 */
class ActivityLogger
{
    public static function log(string $action, string $module, ?int $recordId, string $description): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => strtoupper($action),
            'module' => $module,
            'record_id' => $recordId,
            'description' => mb_substr($description, 0, 255),
            'ip_address' => Request::ip(),
        ]);
    }
}
