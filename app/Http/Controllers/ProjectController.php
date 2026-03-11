<?php

namespace App\Http\Controllers;

use App\Jobs\SendProjectNotificationJob;
use App\Models\AuditLog;
use App\Models\Approval;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    // ── Submit form ────────────────────────────────────────────────────────────
    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'files'       => ['nullable', 'array', 'max:5'],
            'files.*'     => ['file', 'max:10240', 'mimes:pdf,doc,docx,zip,png,jpg,jpeg'],
        ]);

        // Handle file uploads
        $filePaths = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('projects/' . Auth::id(), 'public');
                $filePaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                ];
            }
        }

        $project = Project::create([
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'files'       => $filePaths ?: null,
            'status'      => 'pending',
        ]);

        // Audit log
        AuditLog::record('submitted', Auth::id(), $project->id, "Project '{$project->title}' submitted.");

        // Queue notification email
        SendProjectNotificationJob::dispatch($project, 'submitted');

        return redirect()->route('dashboard')
            ->with('success', 'Project submitted successfully! You will be notified once reviewed.');
    }

    public function show(Project $project)
    {
        // Regular users can only see their own projects
        if (! Auth::user()->isAdmin() && $project->user_id !== Auth::id()) {
            abort(403);
        }

        $project->load(['user', 'approvals.admin', 'auditLogs.user']);

        return view('projects.show', compact('project'));
    }

    // ── Admin: approve via stored procedure ───────────────────────────────────
    public function approve(Project $project)
    {
        Gate::authorize('approve', $project);

        // Call MySQL stored procedure
        DB::statement('CALL sp_approve_project(?, ?, @status)', [$project->id, Auth::id()]);
        $result = DB::select('SELECT @status AS status');
        $status = $result[0]->status ?? 'failure';

        if ($status !== 'success') {
            return back()->with('error', 'Approval failed. The project may have already been processed.');
        }

        $project->refresh();

        // Queue approval email
        SendProjectNotificationJob::dispatch($project, 'approved');

        return back()->with('success', "Project '{$project->title}' has been approved.");
    }

    // ── Admin: reject ─────────────────────────────────────────────────────────
    public function reject(Request $request, Project $project)
    {
        Gate::authorize('approve', $project);

        $request->validate([
            'reason' => ['required', 'string', 'min:10'],
        ]);

        $project->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        Approval::create([
            'project_id' => $project->id,
            'admin_id'   => Auth::id(),
            'action'     => 'rejected',
            'reason'     => $request->reason,
        ]);

        AuditLog::record('rejected', Auth::id(), $project->id,
            "Project '{$project->title}' rejected. Reason: {$request->reason}");

        // Queue rejection email
        SendProjectNotificationJob::dispatch($project, 'rejected');

        return back()->with('success', "Project '{$project->title}' has been rejected.");
    }

    // ── Admin: bulk actions ───────────────────────────────────────────────────
    public function bulkAction(Request $request)
    {
        Gate::authorize('bulk-action', Project::class);

        $request->validate([
            'action'      => ['required', 'in:approve,reject'],
            'project_ids' => ['required', 'array'],
            'reason'      => ['required_if:action,reject', 'nullable', 'string'],
        ]);

        $projects = Project::whereIn('id', $request->project_ids)
                           ->where('status', 'pending')
                           ->get();

        foreach ($projects as $project) {
            if ($request->action === 'approve') {
                DB::statement('CALL sp_approve_project(?, ?, @status)', [$project->id, Auth::id()]);
                SendProjectNotificationJob::dispatch($project->fresh(), 'approved');
            } else {
                $project->update(['status' => 'rejected', 'rejection_reason' => $request->reason]);
                Approval::create([
                    'project_id' => $project->id,
                    'admin_id'   => Auth::id(),
                    'action'     => 'rejected',
                    'reason'     => $request->reason,
                ]);
                AuditLog::record('rejected', Auth::id(), $project->id, "Bulk rejected.");
                SendProjectNotificationJob::dispatch($project, 'rejected');
            }
        }

        return back()->with('success', count($projects) . ' project(s) have been ' . $request->action . 'd.');
    }
}
