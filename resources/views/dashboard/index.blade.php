@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- ── Page Header ─────────────────────────────────────────────────────────── --}}
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h1>
        <p class="text-muted mb-0 small">
            {{ Auth::user()->isAdmin() ? 'All Projects Overview' : 'Your Submissions Overview' }}
        </p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Submit Project
    </a>
</div>

{{-- ── Stats Cards ─────────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Total Projects', 'value' => $stats['total'],    'icon' => 'bi-folder2',         'color' => '#4f46e5', 'bg' => '#eef2ff', 'pct' => 100],
            ['label' => 'Pending',        'value' => $stats['pending'],  'icon' => 'bi-clock-history',   'color' => '#d97706', 'bg' => '#fffbeb', 'pct' => $stats['total'] ? round($stats['pending']  / $stats['total'] * 100) : 0],
            ['label' => 'Approved',       'value' => $stats['approved'], 'icon' => 'bi-check-circle',    'color' => '#059669', 'bg' => '#ecfdf5', 'pct' => $stats['total'] ? round($stats['approved'] / $stats['total'] * 100) : 0],
            ['label' => 'Rejected',       'value' => $stats['rejected'], 'icon' => 'bi-x-circle',        'color' => '#dc2626', 'bg' => '#fef2f2', 'pct' => $stats['total'] ? round($stats['rejected'] / $stats['total'] * 100) : 0],
        ];
    @endphp

    @foreach($cards as $card)
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="icon-wrap" style="background:{{ $card['bg'] }}; color:{{ $card['color'] }}">
                    <i class="bi {{ $card['icon'] }}"></i>
                </div>
                <span class="percent badge" style="background:{{ $card['bg'] }}; color:{{ $card['color'] }}">
                    {{ $card['pct'] }}%
                </span>
            </div>
            <div class="number">{{ $card['value'] }}</div>
            <div class="label">{{ $card['label'] }}</div>
            <div class="progress mt-2" style="height:3px">
                <div class="progress-bar" style="width:{{ $card['pct'] }}%; background:{{ $card['color'] }}"></div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Chart Row ────────────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="fw-bold text-dark mb-3">Status Distribution</h6>
            <div style="position:relative; height:220px;">
                <canvas id="donutChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="fw-bold text-dark mb-3">Submissions Over Time (last 7 days)</h6>
            <div style="position:relative; height:220px;">
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ── Filters + Table ─────────────────────────────────────────────────────── --}}
<div class="table-card">
    {{-- Filter Bar --}}
    <div class="p-3 border-bottom bg-light d-flex flex-wrap gap-2 align-items-end">
        <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap gap-2 align-items-end w-100" id="filterForm">

            <div>
                <label class="form-label small fw-medium mb-1">Search</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Project or submitter…"
                           value="{{ request('search') }}" style="min-width:180px">
                </div>
            </div>

            <div>
                <label class="form-label small fw-medium mb-1">Status</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div>
                <label class="form-label small fw-medium mb-1">From</label>
                <input type="date" name="date_from" class="form-control form-control-sm"
                       value="{{ request('date_from') }}">
            </div>

            <div>
                <label class="form-label small fw-medium mb-1">To</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                       value="{{ request('date_to') }}">
            </div>

            <div>
                <label class="form-label small fw-medium mb-1">Sort By</label>
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="created_at" {{ request('sort','created_at') === 'created_at' ? 'selected' : '' }}>Submission Date</option>
                    <option value="updated_at" {{ request('sort') === 'updated_at' ? 'selected' : '' }}>Last Updated</option>
                    <option value="title"      {{ request('sort') === 'title'      ? 'selected' : '' }}>Title</option>
                    <option value="status"     {{ request('sort') === 'status'     ? 'selected' : '' }}>Status</option>
                </select>
            </div>

            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </form>
    </div>

    {{-- Bulk Actions (Admin) --}}
    @if(Auth::user()->isAdmin())
    <div class="p-2 bg-white border-bottom" id="bulkBar" style="display:none!important">
        <form method="POST" action="{{ route('projects.bulk') }}" id="bulkForm">
            @csrf
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <span class="text-muted small" id="selectedCount">0 selected</span>
                <button type="submit" name="action" value="approve"
                        class="btn btn-sm btn-success"
                        onclick="return confirmBulk('approve')">
                    <i class="bi bi-check-all me-1"></i>Bulk Approve
                </button>
                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#bulkRejectModal">
                    <i class="bi bi-x-lg me-1"></i>Bulk Reject
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table mb-0" id="projectsTable">
            <thead>
                <tr>
                    @if(Auth::user()->isAdmin())
                    <th><input type="checkbox" id="selectAll" class="form-check-input"></th>
                    @endif
                    <th>Project</th>
                    @if(Auth::user()->isAdmin())<th>Submitter</th>@endif
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    @if(Auth::user()->isAdmin())
                    <td>
                        @if($project->status === 'pending')
                        <input type="checkbox" class="form-check-input row-check" value="{{ $project->id }}">
                        @endif
                    </td>
                    @endif

                    <td>
                        <a href="{{ route('projects.show', $project) }}" class="fw-semibold text-dark text-decoration-none">
                            {{ $project->title }}
                        </a>
                        @if($project->files && count($project->files))
                        <span class="badge bg-light text-muted ms-1 small">
                            <i class="bi bi-paperclip"></i> {{ count($project->files) }}
                        </span>
                        @endif
                    </td>

                    @if(Auth::user()->isAdmin())
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar" style="width:28px;height:28px;font-size:.7rem;">
                                {{ strtoupper(substr($project->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="small fw-medium">{{ $project->user->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $project->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    @endif

                    <td class="text-muted small">{{ $project->created_at->format('M d, Y') }}</td>

                    <td>
                        @php
                            $badges = ['pending' => 'badge-pending', 'approved' => 'badge-approved', 'rejected' => 'badge-rejected'];
                            $icons  = ['pending' => 'bi-clock',      'approved' => 'bi-check-circle','rejected' => 'bi-x-circle'];
                        @endphp
                        <span class="status-badge {{ $badges[$project->status] ?? 'badge-pending' }}">
                            <i class="bi {{ $icons[$project->status] ?? 'bi-clock' }}"></i>
                            {{ ucfirst($project->status) }}
                        </span>
                    </td>

                    <td class="text-muted small">{{ $project->updated_at->diffForHumans() }}</td>

                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('projects.show', $project) }}"
                               class="btn btn-sm btn-outline-secondary"
                               data-bs-toggle="tooltip" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if(Auth::user()->isAdmin() && $project->status === 'pending')
                            {{-- Approve --}}
                            <form method="POST" action="{{ route('projects.approve', $project) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success"
                                        data-bs-toggle="tooltip" title="Approve"
                                        onclick="return confirm('Approve this project?')">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>

                            {{-- Reject (opens modal) --}}
                            <button class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal"
                                    data-project-id="{{ $project->id }}"
                                    data-project-title="{{ $project->title }}"
                                    data-bs-toggle2="tooltip" title="Reject">
                                <i class="bi bi-x-lg"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-folder2-open fs-1 d-block mb-2"></i>
                        No projects found. <a href="{{ route('projects.create') }}">Submit your first project.</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($projects->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <div class="text-muted small">
            Showing {{ $projects->firstItem() }}–{{ $projects->lastItem() }} of {{ $projects->total() }} results
        </div>
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- ── Reject Modal ─────────────────────────────────────────────────────────── --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-x-circle text-danger me-2"></i>Reject Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" id="rejectForm">
                @csrf
                <div class="modal-body">
                    <p class="text-muted small mb-3">Rejecting: <strong id="rejectProjectTitle"></strong></p>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="4"
                                  placeholder="Explain why this project is being rejected (required, min 10 chars)…"
                                  minlength="10" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Reject Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── Bulk Reject Modal ────────────────────────────────────────────────────── --}}
@if(Auth::user()->isAdmin())
<div class="modal fade" id="bulkRejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-x-circle text-danger me-2"></i>Bulk Reject Projects</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('projects.bulk') }}" id="bulkRejectForm">
                @csrf
                <input type="hidden" name="action" value="reject">
                <div id="bulkHiddenIds"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="4"
                                  placeholder="Reason for bulk rejection…"
                                  minlength="10" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Selected</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// ── Reject Modal ──────────────────────────────────────────────────────────────
document.getElementById('rejectModal')?.addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('rejectProjectTitle').textContent = btn.dataset.projectTitle;
    document.getElementById('rejectForm').action =
        '/projects/' + btn.dataset.projectId + '/reject';
});

// ── Select All / Bulk ─────────────────────────────────────────────────────────
const selectAll  = document.getElementById('selectAll');
const bulkBar    = document.getElementById('bulkBar');
const countEl    = document.getElementById('selectedCount');

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-check:checked');
    if (bulkBar) {
        bulkBar.style.display = checked.length ? 'block' : 'none';
        if (countEl) countEl.textContent = checked.length + ' selected';
    }
}

selectAll?.addEventListener('change', function() {
    document.querySelectorAll('.row-check').forEach(c => c.checked = this.checked);
    updateBulkBar();
});
document.querySelectorAll('.row-check').forEach(c => c.addEventListener('change', updateBulkBar));

// Inject selected IDs into bulk reject form
document.getElementById('bulkRejectModal')?.addEventListener('show.bs.modal', function() {
    const container = document.getElementById('bulkHiddenIds');
    container.innerHTML = '';
    document.querySelectorAll('.row-check:checked').forEach(c => {
        container.innerHTML += `<input type="hidden" name="project_ids[]" value="${c.value}">`;
    });
});

document.getElementById('bulkForm')?.addEventListener('submit', function(e) {
    const ids = [...document.querySelectorAll('.row-check:checked')].map(c => c.value);
    ids.forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'project_ids[]'; inp.value = id;
        this.appendChild(inp);
    });
});

function confirmBulk(action) {
    const n = document.querySelectorAll('.row-check:checked').length;
    return n > 0 && confirm(`${action} ${n} project(s)?`);
}

// ── Charts ────────────────────────────────────────────────────────────────────
const donut = new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Approved', 'Rejected'],
        datasets: [{
            data: [{{ $stats['pending'] }}, {{ $stats['approved'] }}, {{ $stats['rejected'] }}],
            backgroundColor: ['#fbbf24', '#10b981', '#ef4444'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 15, font: { size: 12 } } }
        }
    }
});

const line = new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode(collect(range(6, 0))->map(fn($d) => now()->subDays($d)->format('M d'))->values()) !!},
        datasets: [{
            label: 'Submissions',
            data: [2, 5, 3, 7, 4, 6, {{ $stats['total'] }}],
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79,70,229,.1)',
            fill: true,
            tension: 0.4,
            pointRadius: 4,
            pointBackgroundColor: '#4f46e5',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

// Tooltips
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
</script>
@endpush
@endsection