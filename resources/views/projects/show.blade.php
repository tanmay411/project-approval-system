@extends('layouts.app')
@section('title', $project->title . ' - ProjectFlow')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Projects</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($project->title, 30) }}</li>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius:16px">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div>
                            <h5 class="fw-bold mb-1" style="color:#1e1b4b">{{ $project->title }}</h5>
                            <div class="text-muted small">Submitted {{ $project->created_at->format('F j, Y \a\t H:i') }}
                            </div>
                        </div>
                        @php
                            $map = ['submitted' => ['badge-submitted', 'bi-send'], 'pending' => ['badge-pending', 'bi-hourglass-split'], 'approved' => ['badge-approved', 'bi-check-circle'], 'rejected' => ['badge-rejected', 'bi-x-circle']];
                            [$cls, $icon] = $map[$project->status] ?? ['badge-submitted', 'bi-send'];
                        @endphp
                        <span class="badge {{ $cls }} rounded-pill px-3 py-2">
                            <i class="bi {{ $icon }} me-1"></i>{{ ucfirst($project->status) }}
                        </span>
                    </div>
                    <hr>
                    <h6 class="fw-semibold mb-2">Description</h6>
                    <p class="text-muted" style="line-height:1.8">{{ $project->description }}</p>
                    @if($project->tags)
                        <div class="mt-3">
                            <h6 class="fw-semibold mb-2">Tags</h6>
                            @foreach(explode(',', $project->tags) as $tag)
                                <span class="badge bg-light text-muted me-1 px-3 py-2">{{ trim($tag) }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($project->files && count($project->files) > 0)
                        <div class="mt-4">
                            <h6 class="fw-semibold mb-3">Attached Files</h6>
                            @foreach($project->files as $file)
                                <div class="d-flex align-items-center justify-content-between p-3 mb-2 rounded"
                                    style="background:#f8fafc;border:1px solid #e2e8f0">
                                    <div class="d-flex align-items-center gap-3">
                                        @php
                                            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                                            $icons = ['pdf' => 'bi-file-pdf text-danger', 'doc' => 'bi-file-word text-primary', 'docx' => 'bi-file-word text-primary', 'xls' => 'bi-file-excel text-success', 'xlsx' => 'bi-file-excel text-success', 'png' => 'bi-file-image text-info', 'jpg' => 'bi-file-image text-info', 'jpeg' => 'bi-file-image text-info', 'zip' => 'bi-file-zip text-warning', 'txt' => 'bi-file-text text-secondary'];
                                            $ficon = $icons[strtolower($ext)] ?? 'bi-file text-muted';
                                        @endphp
                                        <i class="bi {{ $ficon }} fs-4"></i>
                                        <div>
                                            <div class="small fw-semibold">{{ $file['name'] }}</div>
                                            <div class="text-muted" style="font-size:.75rem">
                                                {{ isset($file['size']) ? round($file['size'] / 1024, 1) . ' KB' : '' }}</div>
                                        </div>
                                    </div>
                                    <a href="{{ asset('storage/' . $file['path']) }}" class="btn btn-sm btn-light" download
                                        style="border-radius:8px">
                                        <i class="bi bi-download me-1"></i>Download
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @if($project->approvals && $project->approvals->count() > 0)
                <div class="card border-0 shadow-sm" style="border-radius:16px">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-clock-history me-2" style="color:#4f46e5"></i>Status History
                        </h6>
                        @foreach($project->approvals as $approval)
                            <div class="d-flex gap-3 mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                    style="width:36px;height:36px;background:{{ $approval->action === 'approved' ? '#22c55e' : '#ef4444' }};font-size:.8rem">
                                    <i class="bi {{ $approval->action === 'approved' ? 'bi-check' : 'bi-x' }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-semibold small">{{ ucfirst($approval->action) }} by
                                            {{ $approval->admin->name ?? 'Admin' }}</span>
                                        <span
                                            class="text-muted small">{{ $approval->actioned_at ? $approval->actioned_at->diffForHumans() : $approval->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if($approval->reason)
                                        <div class="mt-1 p-2 rounded small text-muted"
                                            style="background:#fff7ed;border-left:3px solid #f59e0b">{{ $approval->reason }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius:16px">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Submitter</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                            style="width:48px;height:48px;background:linear-gradient(135deg,#4f46e5,#818cf8);font-size:1.1rem">
                            {{ strtoupper(substr($project->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $project->user->name }}</div>
                            <div class="text-muted small">{{ $project->user->email }}</div>
                            <span class="badge bg-light text-muted small">{{ ucfirst($project->user->role) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin() && in_array($project->status, ['submitted', 'pending']))
                <div class="card border-0 shadow-sm mb-4" style="border-radius:16px">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-shield-check me-2" style="color:#4f46e5"></i>Admin Actions</h6>
                        <button class="btn btn-success w-100 mb-2 fw-semibold" onclick="approveProject({{ $project->id }})"
                            style="border-radius:8px">
                            <i class="bi bi-check-circle me-2"></i>Approve Project
                        </button>
                        <button class="btn btn-danger w-100 fw-semibold" data-bs-toggle="collapse" data-bs-target="#rejectBox"
                            style="border-radius:8px">
                            <i class="bi bi-x-circle me-2"></i>Reject Project
                        </button>
                        <div class="collapse mt-3" id="rejectBox">
                            <form method="POST" action="/projects/{{ $project->id }}/reject">
                                @csrf @method('PATCH')
                                <label class="form-label small fw-semibold">Reason <span class="text-danger">*</span></label>
                                <textarea name="reason" class="form-control mb-2" rows="3" required
                                    placeholder="Provide a clear reason..."></textarea>
                                <button type="submit" class="btn btn-danger w-100" style="border-radius:8px">Confirm
                                    Rejection</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card border-0 shadow-sm" style="border-radius:16px">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Project Info</h6>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Submitted</span>
                        <span class="fw-semibold">{{ $project->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Last Updated</span>
                        <span class="fw-semibold">{{ $project->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Files</span>
                        <span class="fw-semibold">{{ count($project->files ?? []) }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Status</span>
                        <span class="badge {{ $cls }} rounded-pill">{{ ucfirst($project->status) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function approveProject(id) {
            if (!confirm('Approve this project?')) return;
            showLoading();
            $.ajax({
                url: '/projects/' + id + '/approve',
                method: 'POST',
                data: { _method: 'PATCH', _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (res) {
                    hideLoading();
                    toastr.success(res.message || 'Project approved!');
                    setTimeout(() => location.reload(), 1200);
                },
                error: function (e) {
                    hideLoading();
                    toastr.error(e.responseJSON?.message || 'Error approving.');
                }
            });
        }
    </script>
@endpush