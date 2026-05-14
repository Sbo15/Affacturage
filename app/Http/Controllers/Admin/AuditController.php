<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        if ($action = $request->get('action')) {
            $query->where('action', 'like', "%{$action}%");
        }
        if ($userId = $request->get('user_id')) {
            $query->where('user_id', $userId);
        }
        if ($from = $request->get('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->paginate(30)->withQueryString();
        $actions = AuditLog::query()->distinct()->orderBy('action')->pluck('action');

        $stats = [
            'total' => AuditLog::count(),
            'today' => AuditLog::whereDate('created_at', today())->count(),
            'week' => AuditLog::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.audit.index', compact('logs', 'actions', 'stats'));
    }

    public function logins(Request $request)
    {
        $query = LoginLog::with('user')->latest('logged_at');

        if ($event = $request->get('event')) {
            $query->where('event', $event);
        }
        if ($accountType = $request->get('account_type')) {
            $query->where('account_type', $accountType);
        }
        if ($email = $request->get('email')) {
            $query->where('email', 'like', "%{$email}%");
        }
        if ($from = $request->get('from')) {
            $query->whereDate('logged_at', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('logged_at', '<=', $to);
        }

        $logs = $query->paginate(30)->withQueryString();

        $stats = [
            'total' => LoginLog::where('event', 'login')->count(),
            'today' => LoginLog::where('event', 'login')->whereDate('logged_at', today())->count(),
            'failed' => LoginLog::where('event', 'failed')->whereDate('logged_at', today())->count(),
            'active_now' => User::where('last_login_at', '>=', now()->subMinutes(30))->count(),
        ];

        return view('admin.audit.logins', compact('logs', 'stats'));
    }
}
