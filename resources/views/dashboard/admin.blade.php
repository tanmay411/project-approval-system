@extends('layouts.app')
@section('title', 'Review Queue - ProjectFlow')
@section('breadcrumb')
<li class="breadcrumb-item active">Review Queue</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="color:#1e1b4b"><i class="bi bi-shield-check me-2" style="color:#4f46e5"></i>Admin Review Queue</h5>
        <p class="text-muted small mb-0">Manage and review all submitted projects</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-success btn-sm fw-semibold" id="bulkApproveBtn" disabled onclick="bulkAction('approve')" style="border-radius:8px">
            <i class="bi bi-check-all me-1"></i>Bulk Approve
        </button>
        <button class="btn btn-danger btn-sm fw-semibold" id="bulkRejectBtn" disabled onclick="openBulkRejectModal()" style="border-radius:8px">
            <i class="bi bi-x-square me-1"></i>Bulk Reject
        </button>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px">
    <div class="card-body p-3">
        <form method="GET" action="/admin/projects" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Project name or submitter..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['submitted','pending','approved','rejected'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Submitter</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id')==$user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Sort By</label>
                <select name="sort" class="form-select form-select-sm">
                    <option value="newest" {{ request('sort','newest')==='newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
                    <option value="title"  {{ request('sort')==='title'  ? 'selected' : '' }}>Title A-Z</option>
                    <option value="status" {{ request('sort')==='status' ? 'selected' : '' }}>By Status</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm w-100 fw-semibold" style="background:#4f46e5;color:#fff;border-radius:8px">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="/admin/projects" class="btn btn-sm btn-light" style="border-radius:8px"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-sm" style="border-radius:12px">
    <div class="card-body p-0">
        <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
            <div class="small text-muted">
                Showing <strong>{{ $projects->firstItem() ?? 0 }}–{{ $projects->lastItem() ?? 0 }}</strong>
                of <strong>{{ $projects->total() }}</strong> projects
            </div>
            <div id="selectionInfo" class="small text-primary fw-semibold d-none">
                <span id="selectedCount">0</span> selected
            </div>
        </div>
        <div class="table-responsive">
            <table class="table project-table mb-0">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                        <th>Project</th>
                        <th>Submitter</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr id="row-{{ $project->id }}">
                        <td><input type="checkbox" class="form-check-input project-checkbox" value="{{ $project->id }}"></td>
                        <td>
                            <a href="/admin/projects/{{ $project->id }}" class="fw-semibold text-decoration-none" style="color:#1e1b4b">
                                {{ Str::limit($project->title, 45) }}
                            </a>
                            <div class="text-muted small">{{ Str::limit($project->description, 60) }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width:30px;height:30px;background:linear-gradient(135deg,#4f46e5,#818cf8);font-size:.7rem">
                                    {{ strtoupper(substr($project->user->name,0,1)) }}
                                </div>
                                <div>
                                    <div class="small fw-semibold">{{ $project->user->name }}</div>
                                    <div class="text-muted" style="font-size:.7rem">{{ $project->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $project->created_at->format('M d, Y') }}</td>
                        <td>
                            @php
                                $map = ['submitted'=>['badge-submitted','bi-send'],'pending'=>['badge-pending','bi-hourglass-split'],'approved'=>['badge-approved','bi-check-circle'],'rejected'=>['badge-rejected','bi-x-circle']];
                                [$cls,$icon] = $map[$project->status] ?? ['badge-submitted','bi-send'];
                            @endphp
                            <span class="badge {{ $cls }} rounded-pill px-3">
                                <i class="bi {{ $icon }} me-1"></i>{{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td class="small text-muted">{{ $project->updated_at->diffForHumans() }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="/admin/projects/{{ $project->id }}" class="btn btn-light btn-sm" style="border-radius:6px" title="View">
                                    <i class="bi bi-eye text-primary"></i>
                                </a>
                                @if(in_array($project->status,['submitted','pending']))
                                <button class="btn btn-success btn-sm" onclick="approveProject({{ $project->id }})" style="border-radius:6px" title="Approve">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="openRejectModal({{ $project->id }},'{{ addslashes($project->title) }}')" style="border-radius:6px" title="Reject">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>No projects found.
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

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-x-circle-fill text-danger me-2"></i>Reject Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <p class="text-muted small mb-3">Rejecting: <strong id="rejectProjectTitle"></strong></p>
                    <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control" rows="4" required
                              placeholder="Provide a clear reason for rejection..."></textarea>
                    <div class="form-text small mt-1">This reason will be emailed to the submitter.</div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-semibold">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Reject Modal -->
<div class="modal fade" id="bulkRejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-x-square-fill text-danger me-2"></i>Bulk Reject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Rejecting <strong id="bulkCount">0</strong> selected projects.</p>
                <label class="form-label fw-semibold">Reason <span class="text-danger">*</span></label>
                <textarea id="bulkReason" class="form-control" rows="3" placeholder="Reason for all selected projects..."></textarea>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger fw-semibold" onclick="bulkAction('reject')">Reject All Selected</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Select All
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.project-checkbox').forEach(cb => cb.checked = this.checked);
    updateBulkButtons();
});
document.querySelectorAll('.project-checkbox').forEach(cb => cb.addEventListener('change', updateBulkButtons));

function updateBulkButtons() {
    const count = getSelected().length;
    document.getElementById('bulkApproveBtn').disabled = count === 0;
    document.getElementById('bulkRejectBtn').disabled  = count === 0;
    document.getElementById('selectionInfo').classList.toggle('d-none', count === 0);
    document.getElementById('selectedCount').textContent = count;
}

function getSelected() {
    return [...document.querySelectorAll('.project-checkbox:checked')].map(cb => cb.value);
}

function approveProject(id) {
    if (!confirm('Approve this project?')) return;
    showLoading();
    $.ajax({
        url: '/projects/' + id + '/approve',
        method: 'POST',
        data: { _method: 'PATCH', _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(res) {
            hideLoading();
            toastr.success(res.message || 'Project approved!');
            setTimeout(() => location.reload(), 1200);
        },
        error: function(e) {
            hideLoading();
            toastr.error(e.responseJSON?.message || 'Error approving project.');
        }
    });
}

function openRejectModal(id, title) {
    document.getElementById('rejectProjectTitle').textContent = title;
    document.getElementById('rejectForm').action = '/projects/' + id + '/reject';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function openBulkRejectModal() {
    document.getElementById('bulkCount').textContent = getSelected().length;
    new bootstrap.Modal(document.getElementById('bulkRejectModal')).show();
}

function bulkAction(action) {
    const ids = getSelected();
    if (!ids.length) return;
    const reason = action === 'reject' ? document.getElementById('bulkReason').value : '';
    if (action === 'reject' && reason.trim().length < 10) {
        toastr.error('Please provide a rejection reason (min. 10 characters).');
        return;
    }
    showLoading();
    $.ajax({
        url: '/admin/projects/bulk-action',
        method: 'POST',
        data: { action, ids, reason, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(res) {
            hideLoading();
            toastr.success(res.message || ids.length + ' projects ' + action + 'd.');
            bootstrap.Modal.getInstance(document.getElementById('bulkRejectModal'))?.hide();
            setTimeout(() => location.reload(), 1200);
        },
        error: function(e) {
            hideLoading();
            toastr.error(e.responseJSON?.message || 'Bulk action failed.');
        }
    });
}
</script>
@endpush
