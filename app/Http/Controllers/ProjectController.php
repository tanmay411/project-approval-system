<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Jobs\SendProjectNotification;
use App\Models\AuditLog;
use App\Models\Approval;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ─────────────────────────────────────────────
    // Dashboard
    // ─────────────────────────────────────────────
    public function dashboard()
    {
        $user  = auth()->user();
        $stats = $this->getStats($user);

        // Chart data — last 7 days
        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date          = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('M d');
            $q             = Project::whereDate('created_at', $date->toDateString());
            if (!$user->isAdmin()) {
                $q->where('user_id', $user->id);
            }
            $chartData[] = $q->count();
        }

        $recentProjects = Project::with(['user', 'latestApproval'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'chartLabels',
            'chartData',
            'recentProjects'
        ));
    }

    // ─────────────────────────────────────────────
    // My Projects List
    // ─────────────────────────────────────────────
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Project::with(['user', 'latestApproval'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->sort === 'oldest', fn($q) => $q->oldest())
            ->when($request->sort === 'title',  fn($q) => $q->orderBy('title'))
            ->when(!$request->sort || $request->sort === 'newest', fn($q) => $q->latest());

        $projects = $query->paginate(15)->withQueryString();
        $stats    = $this->getStats($user);

        return view('projects.index', compact('projects', 'stats'));
    }

    // ─────────────────────────────────────────────
    // Create Form
    // ─────────────────────────────────────────────
    public function create()
    {
        return view('projects.create');
    }

    // ─────────────────────────────────────────────
    // Store New Project
    // ─────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:5000',
            'tags'        => 'nullable|string|max:255',
            'files'       => 'nullable|array|max:5',
            'files.*'     => 'file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,zip,txt',
        ]);

        $files = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path    = $file->store('projects/' . auth()->id(), 'public');
                $files[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                ];
            }
        }

        $project = Project::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'tags'        => $request->tags,
            'status'      => 'submitted',
            'files'       => $files ?: null,
        ]);

        // Audit log
        AuditLog::create([
            'user_id'     => auth()->id(),
            'project_id'  => $project->id,
            'action'      => 'project_submitted',
            'description' => "Project '{$project->title}' submitted.",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);

        // Queue email (only if job exists)
        try {
            SendProjectNotification::dispatch($project, 'submitted');
        } catch (\Exception $e) {
            \Log::error('Email dispatch failed: ' . $e->getMessage());
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project submitted successfully! You will be notified once reviewed.');
    }

    // ─────────────────────────────────────────────
    // Show Single Project
    // ─────────────────────────────────────────────
    public function show(Project $project)
    {
        // Only owner or admin can view
        if (!auth()->user()->isAdmin() && $project->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        $project->load(['user', 'approvals.admin', 'auditLogs.user']);
        return view('projects.show', compact('project'));
    }

    // ─────────────────────────────────────────────
    // Stats Helper
    // ─────────────────────────────────────────────
    private function getStats(User $user): array
    {
        $q = Project::query();
        if (!$user->isAdmin()) {
            $q->where('user_id', $user->id);
        }

        $total     = (clone $q)->count();
        $submitted = (clone $q)->where('status', 'submitted')->count();
        $pending   = (clone $q)->where('status', 'pending')->count();
        $approved  = (clone $q)->where('status', 'approved')->count();
        $rejected  = (clone $q)->where('status', 'rejected')->count();

        return compact('total', 'submitted', 'pending', 'approved', 'rejected');
    }
}
