<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Jobs\SendProjectNotification;
use App\Models\Approval;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function projectsIndex(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }

        $query = Project::with(['user', 'latestApproval'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->search, fn($q) => $q->where(function ($q2) use ($request) {
                $q2->where('title', 'like', "%{$request->search}%")
                   ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$request->search}%"));
            }))
            ->when($request->sort === 'oldest', fn($q) => $q->oldest())
            ->when($request->sort === 'title',  fn($q) => $q->orderBy('title'))
            ->when($request->sort === 'status', fn($q) => $q->orderBy('status'))
            ->when(!$request->sort || $request->sort === 'newest', fn($q) => $q->latest());

        $projects = $query->paginate(20)->withQueryString();
        $users    = User::orderBy('name')->get();

        return view('dashboard.admin', compact('projects', 'users'));
    }

    public function projectShow(Project $project)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }
        $project->load(['user', 'approvals.admin', 'auditLogs.user']);
        return view('projects.show', compact('project'));
    }

    public function approveProject(Request $request, Project $project)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }

        if (!in_array($project->status, ['submitted', 'pending'])) {
            if ($request->wantsJson()) {
                return response()->json(['message' => "Cannot approve. Status: {$project->status}"], 422);
            }
            return back()->with('error', "Cannot approve. Status: {$project->status}");
        }

        try {
            DB::select("CALL sp_approve_project(?, ?, @result)", [$project->id, auth()->id()]);
            $result = DB::select("SELECT @result AS result")[0]->result;
            if ($result !== 'SUCCESS') {
                throw new \Exception("Stored procedure returned: {$result}");
            }
        } catch (\Exception $e) {
            DB::transaction(function () use ($project) {
                $project->update(['status' => 'approved']);
                Approval::create([
                    'project_id'  => $project->id,
                    'admin_id'    => auth()->id(),
                    'action'      => 'approved',
                    'reason'      => null,
                    'actioned_at' => now(),
                ]);
                AuditLog::create([
                    'user_id'     => auth()->id(),
                    'project_id'  => $project->id,
                    'action'      => 'project_approved',
                    'description' => "Project '{$project->title}' approved by admin ID " . auth()->id(),
                    'ip_address'  => request()->ip(),
                    'user_agent'  => request()->userAgent(),
                ]);
            });
        }

        $project->refresh();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Project approved successfully.',
                'project' => new ProjectResource($project->load('user')),
            ]);
        }

        return back()->with('success', "Project '{$project->title}' approved successfully.");
    }

    public function rejectProject(Request $request, Project $project)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }

        $request->validate([
            'reason' => 'required|string|min:10|max:1000',
        ]);

        if (!in_array($project->status, ['submitted', 'pending'])) {
            if ($request->wantsJson()) {
                return response()->json(['message' => "Cannot reject. Status: {$project->status}"], 422);
            }
            return back()->with('error', "Cannot reject. Status: {$project->status}");
        }

        DB::transaction(function () use ($project, $request) {
            $project->update(['status' => 'rejected']);
            Approval::create([
                'project_id'  => $project->id,
                'admin_id'    => auth()->id(),
                'action'      => 'rejected',
                'reason'      => $request->reason,
                'actioned_at' => now(),
            ]);
            AuditLog::create([
                'user_id'     => auth()->id(),
                'project_id'  => $project->id,
                'action'      => 'project_rejected',
                'description' => "Project '{$project->title}' rejected. Reason: {$request->reason}",
                'ip_address'  => request()->ip(),
                'user_agent'  => request()->userAgent(),
            ]);
        });

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Project rejected successfully.']);
        }

        return back()->with('success', "Project '{$project->title}' rejected successfully.");
    }

    public function bulkAction(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $request->validate([
            'action' => 'required|in:approve,reject',
            'ids'    => 'required|array|min:1|max:50',
            'ids.*'  => 'integer|exists:projects,id',
            'reason' => 'required_if:action,reject|string|min:10|max:1000',
        ]);

        $projects  = Project::whereIn('id', $request->ids)
                        ->whereIn('status', ['submitted', 'pending'])
                        ->get();

        if ($projects->isEmpty()) {
            return response()->json(['message' => 'No approvable projects found.'], 422);
        }

        $processed = 0;

        foreach ($projects as $project) {
            try {
                if ($request->action === 'approve') {
                    try {
                        DB::select("CALL sp_approve_project(?, ?, @result)", [$project->id, auth()->id()]);
                        $result = DB::select("SELECT @result AS result")[0]->result;
                        if ($result !== 'SUCCESS') throw new \Exception($result);
                    } catch (\Exception $e) {
                        DB::transaction(function () use ($project) {
                            $project->update(['status' => 'approved']);
                            Approval::create(['project_id' => $project->id, 'admin_id' => auth()->id(), 'action' => 'approved', 'reason' => null, 'actioned_at' => now()]);
                            AuditLog::create(['user_id' => auth()->id(), 'project_id' => $project->id, 'action' => 'project_approved', 'description' => 'Bulk approved', 'ip_address' => request()->ip(), 'user_agent' => request()->userAgent()]);
                        });
                    }
                } else {
                    DB::transaction(function () use ($project, $request) {
                        $project->update(['status' => 'rejected']);
                        Approval::create(['project_id' => $project->id, 'admin_id' => auth()->id(), 'action' => 'rejected', 'reason' => $request->reason, 'actioned_at' => now()]);
                        AuditLog::create(['user_id' => auth()->id(), 'project_id' => $project->id, 'action' => 'project_rejected', 'description' => "Bulk rejected. Reason: {$request->reason}", 'ip_address' => request()->ip(), 'user_agent' => request()->userAgent()]);
                    });
                }
                $processed++;
            } catch (\Exception $e) {
                \Log::error("Bulk action failed for project {$project->id}: " . $e->getMessage());
            }
        }

        return response()->json([
            'message'   => "{$processed} project(s) {$request->action}d successfully.",
            'processed' => $processed,
        ]);
    }

    public function usersIndex(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }

        $users = User::withCount('projects')
            ->when($request->search, fn($q) => $q
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->role, fn($q) => $q->where('role', $request->role))
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function auditLogs(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized. Admin access only.');
        }

        $logs = AuditLog::with(['user', 'project'])
            ->when($request->action,  fn($q) => $q->where('action', $request->action))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->latest()
            ->paginate(30);

        $users   = User::orderBy('name')->get();
        $actions = AuditLog::distinct()->pluck('action');

        return view('admin.audit-logs', compact('logs', 'users', 'actions'));
    }
}
