@extends('layouts.app')
@section('title', 'My Projects - ProjectFlow')
@section('breadcrumb')
<li class="breadcrumb-item active">My Projects</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-700 mb-0" style="color:#1e1b4b"><i class="bi bi-folder2-open me-2" style="color:#4f46e5"></i>My Projects</h5>
        <p class="text-muted small mb-0">View and track all your submitted projects</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-sm fw-semibold"
       style="background:#4f46e5;color:#fff;border-radius:8px">
        <i class="bi bi-plus-lg me-1"></i>New Project
    </a>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    @foreach([
        ['label' => 'Total',    'value' => $stats['total'],    'color' => '#4f46e5', 'bg' => '#eef2ff', 'icon' => 'bi-folder2'],
        ['label' => 'Pending',  'value' => $stats['pending'],  'color' => '#f59e0b', 'bg' => '#fffbeb', 'icon' => 'bi-hourglass-split'],
        ['label' => 'Approved', 'value' => $stats['approved'], 'color' => '#22c55e', 'bg' => '#f0fdf4', 'icon' => 'bi-check-circle'],
        ['label' => 'Rejected', 'value' => $stats['rejected'], 'color' => '#ef4444', 'bg' => '#fff1f2', 'icon' => 'bi-x-circle'],
    ] as $s)
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3" style="border-radius:12px;background:{{ $s['bg'] }}">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:42px;height:42px;background:{{ $s['color'] }}20">
                <i class="bi {{ $s['icon'] }} fs-5" style="color:{{ $s['color'] }}"></i>
            </div>
            <div>
                <div class="fw-700 fs-5" style="color:{{ $s['color'] }}">{{ $s['value'] }}</div>
                <div class="small text-muted">{{ $s['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="🔍 Search projects..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['submitted','pending','approved','rejected'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="sort" class="form-select form-select-sm">
                    <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="title"  {{ request('sort')==='title'  ? 'selected' : '' }}>Title A-Z</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm w-100" style="background:#4f46e5;color:#fff;border-radius:8px">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-sm" style="border-radius:12px">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table project-table mb-0">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Files</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>
                            <a href="{{ route('projects.show', $project) }}"
                               class="fw-semibold text-decoration-none" style="color:#1e1b4b">
                                {{ Str::limit($project->title, 50) }}
                            </a>
                            @if($project->tags)
                            <div class="mt-1">
                                @foreach(explode(',', $project->tags) as $tag)
                                <span class="badge bg-light text-muted me-1" style="font-size:0.65rem">{{ trim($tag) }}</span>
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $project->created_at->format('M d, Y') }}</td>
                        <td>
                            @php
                                $statusMap = [
                                    'submitted' => ['badge-submitted','bi-send'],
                                    'pending'   => ['badge-pending','bi-hourglass-split'],
                                    'approved'  => ['badge-approved','bi-check-circle'],
                                    'rejected'  => ['badge-rejected','bi-x-circle'],
                                ];
                                [$cls, $icon] = $statusMap[$project->status] ?? ['badge-submitted','bi-send'];
                            @endphp
                            <span class="badge {{ $cls }} rounded-pill px-3">
                                <i class="bi {{ $icon }} me-1"></i>{{ ucfirst($project->status) }}
                            </span>
                            @if($project->status === 'rejected' && $project->latestApproval?->reason)
                            <div class="mt-1">
                                <small class="text-danger">
                                    <i class="bi bi-info-circle me-1"></i>
                                    {{ Str::limit($project->latestApproval->reason, 60) }}
                                </small>
                            </div>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $project->files_count }} file(s)</td>
                        <td class="text-muted small">{{ $project->updated_at->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('projects.show', $project) }}"
                               class="btn btn-light btn-sm" style="border-radius:6px" title="View">
                                <i class="bi bi-eye text-primary"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>
                            No projects yet.
                            <a href="{{ route('projects.create') }}" class="d-block mt-2 text-primary small">
                                Submit your first project →
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($projects->hasPages())
        <div class="p-3 border-top">
            {{ $projects->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
