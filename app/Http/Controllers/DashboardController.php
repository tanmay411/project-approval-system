<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = $user->isAdmin() ? Project::with('user') : $user->projects()->with('user');

        // ── Filters ──────────────────────────────────────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // ── Sorting ───────────────────────────────────────────────────────────
        $sortField = in_array($request->sort, ['created_at', 'updated_at', 'title', 'status'])
            ? $request->sort : 'created_at';
        $sortDir = $request->dir === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortField, $sortDir);

        $projects = $query->paginate(10)->appends($request->query());

        // ── Stats ─────────────────────────────────────────────────────────────
        $baseQuery = $user->isAdmin() ? Project::query() : $user->projects();
        $total     = (clone $baseQuery)->count();
        $pending   = (clone $baseQuery)->where('status', 'pending')->count();
        $approved  = (clone $baseQuery)->where('status', 'approved')->count();
        $rejected  = (clone $baseQuery)->where('status', 'rejected')->count();

        $stats = compact('total', 'pending', 'approved', 'rejected');

        return view('dashboard.index', compact('projects', 'stats'));
    }
}
