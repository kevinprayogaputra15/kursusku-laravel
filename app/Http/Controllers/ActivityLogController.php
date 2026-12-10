<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /** Halaman Audit Log (khusus Admin, dibatasi di route). */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'action' => ['nullable', 'in:'.implode(',', ActivityLog::ACTIONS)],
            'module' => ['nullable', 'string', 'max:50'],
            'user_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date'],
        ]);

        $logs = ActivityLog::query()
            ->with('user')
            ->when($filters['action'] ?? null, fn ($q, $v) => $q->where('action', $v))
            ->when($filters['module'] ?? null, fn ($q, $v) => $q->where('module', $v))
            ->when($filters['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($filters['date'] ?? null, fn ($q, $v) => $q->whereDate('created_at', $v))
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'filters' => $filters,
            'actions' => ActivityLog::ACTIONS,
            'modules' => ActivityLog::query()->select('module')->distinct()->orderBy('module')->pluck('module'),
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'role']),
        ]);
    }
}
