@extends('layouts.app')
@section('title', 'Dashboard - ProjectFlow')
@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Welcome Bar -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-700 mb-0" style="color:#1e1b4b">
            Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }},
            {{ auth()->user()->name }} 👋
        </h5>
        <p class="text-muted small mb-0">Here's what's happening with your projects today.</p>
    </div>
    @if(!auth()->user()->isAdmin())
    <a href="{{ route('projects.create') }}" class="btn btn-sm" style="background:#4f46e5;color:#fff;border-radius:8px">
        <i class="bi bi-plus-lg me-1"></i>New Project
    </a>
    @endif
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card card shadow-sm" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff)">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon-box" style="background:#4f46e5">
                    <i class="bi bi-folder2" style="color:#fff"></i>
                </div>
                <span class="stat-percent" style="color:#4f46e5">100%</span>
            </div>
            <div class="stat-value" style="color:#1e1b4b">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Projects</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card card shadow-sm" style="background:linear-gradient(135deg,#fffbeb,#fef3c7)">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon-box" style="background:#f59e0b">
                    <i class="bi bi-hourglass-split" style="color:#fff"></i>
                </div>
                <span class="stat-percent" style="color:#b45309">{{ $stats['total'] > 0 ? round($stats['pending']/$stats['total']*100) : 0 }}%</span>
            </div>
            <div class="stat-value" style="color:#92400e">{{ $stats['pending'] }}</div>
            <div class="stat-label">Pending Review</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card card shadow-sm" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7)">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon-box" style="background:#22c55e">
                    <i class="bi bi-check-circle" style="color:#fff"></i>
                </div>
                <span class="stat-percent" style="color:#166534">{{ $stats['total'] > 0 ? round($stats['approved']/$stats['total']*100) : 0 }}%</span>
            </div>
            <div class="stat-value" style="color:#166534">{{ $stats['approved'] }}</div>
            <div class="stat-label">Approved</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card card shadow-sm" style="background:linear-gradient(135deg,#fff1f2,#fee2e2)">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="icon-box" style="background:#ef4444">
                    <i class="bi bi-x-circle" style="color:#fff"></i>
                </div>
                <span class="stat-percent" style="color:#991b1b">{{ $stats['total'] > 0 ? round($stats['rejected']/$stats['total']*100) : 0 }}%</span>
            </div>
            <div class="stat-value" style="color:#991b1b">{{ $stats['rejected'] }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:12px">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-700 mb-0">Project Submissions (Last 7 Days)</h6>
                    <span class="badge bg-light text-muted small">Weekly</span>
                </div>
                <canvas id="submissionsChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px">
            <div class="card-body p-4">
                <h6 class="fw-700 mb-3">Status Distribution</h6>
                <canvas id="statusChart" height="200"></canvas>
                <div class="mt-3">
                    @foreach([['Submitted','#6366f1'],['Pending','#f59e0b'],['Approved','#22c55e'],['Rejected','#ef4444']] as [$label, $color])
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:10px;height:10px;border-radius:50%;background:{{$color}}"></div>
                            <span class="small">{{$label}}</span>
                        </div>
                        <span class="small fw-semibold">{{ $stats[strtolower($label)] ?? 0 }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Projects Table -->
<div class="card border-0 shadow-sm" style="border-radius:12px">
    <div class="card-body p-0">
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-700 mb-0">
                {{ auth()->user()->isAdmin() ? 'Recent Projects' : 'My Recent Projects' }}
            </h6>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.projects.index') : route('projects.index') }}"
               class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:0.8rem">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table project-table mb-0">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Submitter</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        @if(auth()->user()->isAdmin())<th>Actions</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProjects as $project)
                    <tr>
                        <td>
                            <a href="{{ route('projects.show', $project) }}" class="fw-semibold text-decoration-none" style="color:#1e1b4b">
                                {{ Str::limit($project->title, 40) }}
                            </a>
                            <div class="text-muted small">{{ Str::limit($project->description, 50) }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width:28px;height:28px;background:linear-gradient(135deg,#4f46e5,#818cf8);font-size:0.7rem">
                                    {{ strtoupper(substr($project->user->name, 0, 1)) }}
                                </div>
                                <span>{{ $project->user->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $project->created_at->format('M d, Y') }}</td>
                        <td>
                            @php
                                $statusMap = [
                                    'submitted' => ['badge-submitted','bi-send','Submitted'],
                                    'pending'   => ['badge-pending','bi-hourglass-split','Pending'],
                                    'approved'  => ['badge-approved','bi-check-circle','Approved'],
                                    'rejected'  => ['badge-rejected','bi-x-circle','Rejected'],
                                ];
                                [$cls, $icon, $label] = $statusMap[$project->status] ?? ['badge-submitted','bi-send','Submitted'];
                            @endphp
                            <span class="badge {{ $cls }} rounded-pill px-3">
                                <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $project->updated_at->diffForHumans() }}</td>
                        @if(auth()->user()->isAdmin())
                        <td>
                            @if($project->status === 'pending' || $project->status === 'submitted')
                            <div class="d-flex gap-1">
                                <button class="btn btn-success btn-sm" onclick="quickApprove({{ $project->id }})"
                                        style="border-radius:6px;font-size:0.75rem">
                                    <i class="bi bi-check"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="openRejectModal({{ $project->id }}, '{{ addslashes($project->title) }}')"
                                        style="border-radius:6px;font-size:0.75rem">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center py-5 text-muted">
                            <i class="bi bi-folder2-open fs-2 d-block mb-2 text-muted"></i>
                            No projects yet.
                            @if(!auth()->user()->isAdmin())
                            <a href="{{ route('projects.create') }}" class="d-block mt-2 small text-primary">Submit your first project →</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-700"><i class="bi bi-x-circle-fill text-danger me-2"></i>Reject Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <p class="text-muted small mb-3">Rejecting: <strong id="rejectProjectTitle"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="4" required
                                  placeholder="Please provide a clear reason for rejection..."></textarea>
                        <div class="form-text small text-muted">This reason will be emailed to the submitter.</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i>Reject Project
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// Submissions Line Chart
const ctx1 = document.getElementById('submissionsChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Submissions',
            data: {!! json_encode($chartData) !!},
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79,70,229,0.08)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#4f46e5',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        }
    }
});

// Status Donut Chart
const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Submitted', 'Pending', 'Approved', 'Rejected'],
        datasets: [{
            data: [
                {{ $stats['submitted'] ?? 0 }},
                {{ $stats['pending'] }},
                {{ $stats['approved'] }},
                {{ $stats['rejected'] }}
            ],
            backgroundColor: ['#6366f1','#f59e0b','#22c55e','#ef4444'],
            borderWidth: 0,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});

// Quick Approve
function quickApprove(id) {
    if (!confirm('Approve this project?')) return;
    showLoading();
    $.post(`/projects/${id}/approve`, { _method: 'PATCH' })
        .done(() => { toastr.success('Project approved!'); setTimeout(() => location.reload(), 1000); })
        .fail(e => { hideLoading(); toastr.error(e.responseJSON?.message || 'Error approving project.'); });
}

// Open Reject Modal
function openRejectModal(id, title) {
    document.getElementById('rejectProjectTitle').textContent = title;
    document.getElementById('rejectForm').action = `/projects/${id}/reject`;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endpush
