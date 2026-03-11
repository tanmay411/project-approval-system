@extends('layouts.app')

@section('title', 'Project Details')

@section('content')

<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Project Details</li>
            </ol>
        </nav>
        <h1>{{ $project->title }}</h1>
        <p class="text-muted small mb-0">
            Submitted by <strong>{{ $project->user->name }}</strong>
            on {{ $project->created_at->format('M d, Y \a\t h:i A') }}
        </p>
    </div>
    @php
        $badges = ['pending' => 'badge-pending', 'approved' => 'badge-approved', 'rejected' => 'badge-rejected'];
        $icons  = ['pending' => 'bi-clock',      'approved' => 'bi-check-circle','rejected' => 'bi-x-circle'];
    @endphp
    <span class="status-badge {{ $badges[$project->status] }}" style="font-size:.95rem;padding:.5em 1em;">
        <i class="bi {{ $icons[$project->status] }}"></i>
        {{ ucfirst($project->status) }}
    </span>
</div>

<div class="row g-4">

    {{-- Main info --}}
    <div class="col-lg-8">

        {{-- Description --}}
        <div class="stat-card mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-file-text me-2 text-primary"></i>Description</h6>
            <p class="text-muted mb-0" style="line-height:1.8;">{{ $project->description }}</p>
        </div>

        {{-- Rejection reason --}}
        @if($project->status === 'rejected' && $project->rejection_reason)
        <div class="alert alert-danger d-flex gap-3 mb-4">
            <i class="bi bi-x-octagon-fill fs-4 mt-1"></i>
            <div>
                <strong class="d-block mb-1">Rejection Reason</strong>
                {{ $project->rejection_reason }}
            </div>
        </div>
        @endif

        {{-- Files --}}
        @if($project->files && count($project->files))
        <div class="stat-card mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-paperclip me-2 text-primary"></i>Attachments ({{ count($project->files) }})</h6>
            <div class="list-group list-group-flush border rounded-3">
                @foreach($project->files as $file)
                <a href="{{ Storage::url($file['path']) }}" target="_blank"
                   class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                    <i class="bi bi-file-earmark-text fs-5 text-primary"></i>
                    <span class="flex-fill">{{ $file['name'] }}</span>
                    <span class="badge bg-light text-muted">
                        {{ number_format($file['size'] / 1024, 1) }} KB
                    </span>
                    <i class="bi bi-download text-muted"></i>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Status History --}}
        @if($project->approvals->count())
        <div class="stat-card mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Status Change History</h6>
            <div class="timeline">
                @foreach($project->approvals->sortByDesc('created_at') as $approval)
                <div class="d-flex gap-3 mb-3">
                    <div class="d-flex flex-column align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center {{ $approval->action === 'approved' ? 'bg-success' : 'bg-danger' }} text-white"
                             style="width:32px;height:32px;font-size:.8rem;flex-shrink:0;">
                            <i class="bi {{ $approval->action === 'approved' ? 'bi-check' : 'bi-x' }}"></i>
                        </div>
                    </div>
                    <div class="flex-fill">
                        <div class="fw-semibold text-dark">
                            {{ ucfirst($approval->action) }} by {{ $approval->admin->name }}
                        </div>
                        @if($approval->reason)
                        <p class="text-muted small mb-1">{{ $approval->reason }}</p>
                        @endif
                        <small class="text-muted">{{ $approval->created_at->format('M d, Y h:i A') }}</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Audit Log --}}
        @if(Auth::user()->isAdmin() && $project->auditLogs->count())
        <div class="stat-card">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check me-2 text-primary"></i>Audit Log</h6>
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>By</th>
                        <th>Description</th>
                        <th>Time</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->auditLogs->sortByDesc('created_at') as $log)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                        <td class="small">{{ $log->user?->name ?? '—' }}</td>
                        <td class="text-muted small">{{ $log->description }}</td>
                        <td class="text-muted small">{{ $log->created_at->format('M d, H:i') }}</td>
                        <td class="text-muted small font-monospace">{{ $log->ip_address }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>

    {{-- Sidebar info + Admin actions --}}
    <div class="col-lg-4">

        {{-- Project Info --}}
        <div class="stat-card mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Project Info</h6>
            <dl class="mb-0">
                <dt class="small text-muted fw-normal">Project ID</dt>
                <dd class="fw-semibold mb-3">#{{ $project->id }}</dd>

                <dt class="small text-muted fw-normal">Submitted By</dt>
                <dd class="mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar">{{ strtoupper(substr($project->user->name, 0, 1)) }}</div>
                        <div>
                            <div class="small fw-semibold">{{ $project->user->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $project->user->email }}</div>
                        </div>
                    </div>
                </dd>

                <dt class="small text-muted fw-normal">Submitted</dt>
                <dd class="mb-3 small">{{ $project->created_at->format('M d, Y h:i A') }}</dd>

                <dt class="small text-muted fw-normal">Last Updated</dt>
                <dd class="mb-0 small">{{ $project->updated_at->diffForHumans() }}</dd>
            </dl>
        </div>

        {{-- Admin Actions --}}
        @if(Auth::user()->isAdmin() && $project->status === 'pending')
        <div class="stat-card border border-2 border-warning-subtle">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check me-2 text-warning"></i>Admin Actions</h6>

            {{-- Approve --}}
            <form method="POST" action="{{ route('projects.approve', $project) }}" class="mb-3">
                @csrf
                <button type="submit" class="btn btn-success w-100"
                        onclick="return confirm('Approve this project?')">
                    <i class="bi bi-check-circle me-2"></i>Approve Project
                </button>
            </form>

            {{-- Reject --}}
            <form method="POST" action="{{ route('projects.reject', $project) }}" id="rejectSideForm">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-medium">Rejection Reason <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control form-control-sm" rows="3"
                              placeholder="Required for rejection…" minlength="10" id="sideReason"></textarea>
                </div>
                <button type="submit" class="btn btn-danger w-100" onclick="return validateReject()">
                    <i class="bi bi-x-circle me-2"></i>Reject Project
                </button>
            </form>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
function validateReject() {
    const reason = document.getElementById('sideReason')?.value.trim();
    if (!reason || reason.length < 10) {
        alert('Please provide a rejection reason (minimum 10 characters).');
        return false;
    }
    return confirm('Reject this project with the given reason?');
}
</script>
@endpush
@endsection
