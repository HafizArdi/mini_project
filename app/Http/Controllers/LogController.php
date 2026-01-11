<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(): View
    {
        $q = trim((string) request()->query('q', ''));
        $action = (string) request()->query('action', '');
        $mine = (string) request()->query('mine', '1');

        $logs = ActivityLog::query()
            ->with('user')
            ->when($mine === '1', fn ($qr) => $qr->where('user_id', auth()->id()))
            ->when($action !== '', fn ($qr) => $qr->where('action', $action))
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('subject_type', 'like', "%{$q}%")
                        ->orWhere('subject_id', 'like', "%{$q}%")
                        ->orWhere('url', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('logs.index', compact('logs', 'q', 'action', 'mine'));
    }
}
