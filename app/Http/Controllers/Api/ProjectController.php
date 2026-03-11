<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Jobs\SendProjectNotificationJob;
use App\Models\AuditLog;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * POST /api/projects — Submit a project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'files'       => ['nullable', 'array', 'max:5'],
            'files.*'     => ['file', 'max:10240', 'mimes:pdf,doc,docx,zip,png,jpg,jpeg'],
        ]);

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

        AuditLog::record('submitted', Auth::id(), $project->id, "Project submitted via API.");
        SendProjectNotificationJob::dispatch($project, 'submitted');

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PATCH /api/projects/{id}/approve — Approve via stored procedure (admin only).
     */
    public function approve(Project $project)
    {
        Gate::authorize('approve', $project);

        DB::statement('CALL sp_approve_project(?, ?, @status)', [$project->id, Auth::id()]);
        $result = DB::select('SELECT @status AS status');
        $status = $result[0]->status ?? 'failure';

        if ($status !== 'success') {
            return response()->json([
                'message' => 'Approval failed. Project may already be processed.',
                'status'  => $status,
            ], 422);
        }

        SendProjectNotificationJob::dispatch($project->fresh(), 'approved');

        return new ProjectResource($project->fresh());
    }

    /**
     * GET /api/projects — List projects (filtered by role).
     */
    public function index(Request $request)
    {
        $query = Auth::user()->isAdmin()
            ? Project::with('user')
            : Auth::user()->projects()->with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $projects = $query->latest()->paginate(15);

        return ProjectResource::collection($projects);
    }
}
