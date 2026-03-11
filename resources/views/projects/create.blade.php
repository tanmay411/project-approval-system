@extends('layouts.app')

@section('title', 'Submit Project')

@section('content')

<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Submit Project</li>
        </ol>
    </nav>
    <h1><i class="bi bi-plus-circle me-2 text-primary"></i>Submit New Project</h1>
    <p class="text-muted small mb-0">Fill in all required fields. You will receive an email confirmation.</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="stat-card">
            <form method="POST" action="{{ route('projects.store') }}"
                  enctype="multipart/form-data" id="submitForm" novalidate>
                @csrf

                {{-- Title --}}
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">
                        Project Title <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           class="form-control form-control-lg @error('title') is-invalid @enderror"
                           value="{{ old('title') }}"
                           placeholder="Enter a clear, descriptive project title"
                           maxlength="255" required>
                    <div class="d-flex justify-content-between mt-1">
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @else
                            <div class="form-text">Max 255 characters</div>
                        @enderror
                        <small class="text-muted" id="titleCount">0 / 255</small>
                    </div>
                </div>

                {{-- Description --}}
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">
                        Project Description <span class="text-danger">*</span>
                    </label>
                    <textarea name="description" id="description" rows="6"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Describe your project goals, scope, and expected outcomes… (min 20 characters)"
                              minlength="20" required>{{ old('description') }}</textarea>
                    <div class="d-flex justify-content-between mt-1">
                        @error('description')
                            <div class="text-danger small">{{ $message }}</div>
                        @else
                            <div class="form-text">Minimum 20 characters</div>
                        @enderror
                        <small id="descCount" class="text-muted">0 characters</small>
                    </div>
                </div>

                {{-- File Upload --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Attachments</label>
                    <div class="upload-area border rounded-3 p-4 text-center position-relative @error('files') border-danger @enderror"
                         id="uploadArea" style="border-style:dashed!important; cursor:pointer; transition:.2s">
                        <input type="file" name="files[]" id="fileInput" multiple class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor:pointer"
                               accept=".pdf,.doc,.docx,.zip,.png,.jpg,.jpeg">
                        <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                        <p class="mb-0 mt-2 fw-medium">Drop files here or click to upload</p>
                        <p class="text-muted small mb-0">PDF, DOC, DOCX, ZIP, PNG, JPG — max 10MB each, up to 5 files</p>
                    </div>
                    @error('files')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <div id="fileList" class="mt-2"></div>
                </div>

                {{-- Real-time validation indicator --}}
                <div id="formStatus" class="d-none alert alert-info small py-2">
                    <i class="bi bi-info-circle me-1"></i>
                    <span id="formStatusText"></span>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                        <span id="btnText"><i class="bi bi-send me-2"></i>Submit Project</span>
                        <span id="btnSpinner" class="d-none">
                            <span class="spinner-border spinner-border-sm me-2"></span>Submitting…
                        </span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>

            </form>
        </div>

        {{-- Info box --}}
        <div class="alert alert-light border mt-3">
            <h6 class="fw-semibold"><i class="bi bi-info-circle me-2 text-primary"></i>What happens next?</h6>
            <ol class="mb-0 small text-muted">
                <li>Your project is submitted with <strong>Pending</strong> status.</li>
                <li>You'll receive a confirmation email immediately.</li>
                <li>An admin will review and approve or reject your submission.</li>
                <li>You'll receive another email with the decision and any feedback.</li>
            </ol>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Character counters with real-time validation
    const title = document.getElementById('title');
    const desc  = document.getElementById('description');

    title.addEventListener('input', function() {
        document.getElementById('titleCount').textContent = this.value.length + ' / 255';
        validateForm();
    });

    desc.addEventListener('input', function() {
        const n = this.value.length;
        const el = document.getElementById('descCount');
        el.textContent = n + ' characters';
        el.className = n < 20 ? 'text-danger small' : 'text-success small';
        validateForm();
    });

    function validateForm() {
        const titleOk = title.value.length >= 3;
        const descOk  = desc.value.length >= 20;
        const btn     = document.getElementById('submitBtn');
        const status  = document.getElementById('formStatus');
        const statusT = document.getElementById('formStatusText');

        if (!titleOk || !descOk) {
            status.className = 'alert alert-warning small py-2';
            const msgs = [];
            if (!titleOk) msgs.push('title (min 3 chars)');
            if (!descOk)  msgs.push('description (min 20 chars)');
            statusT.textContent = 'Still needed: ' + msgs.join(', ');
            status.classList.remove('d-none');
        } else {
            status.className = 'alert alert-success small py-2';
            statusT.textContent = 'All required fields complete — ready to submit!';
            status.classList.remove('d-none');
        }
    }

    // File upload UI
    const fileInput  = document.getElementById('fileInput');
    const fileList   = document.getElementById('fileList');
    const uploadArea = document.getElementById('uploadArea');

    uploadArea.addEventListener('dragover', e => {
        e.preventDefault();
        uploadArea.style.background = '#f0eeff';
        uploadArea.style.borderColor = '#4f46e5';
    });
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.style.background = '';
        uploadArea.style.borderColor = '';
    });
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        uploadArea.style.background = '';
        fileInput.files = e.dataTransfer.files;
        renderFiles();
    });

    fileInput.addEventListener('change', renderFiles);

    function renderFiles() {
        const files = fileInput.files;
        if (!files.length) { fileList.innerHTML = ''; return; }
        let html = '<div class="list-group list-group-flush border rounded-3 mt-2">';
        [...files].forEach((f, i) => {
            const size = f.size > 1048576 ? (f.size/1048576).toFixed(1)+'MB' : Math.round(f.size/1024)+'KB';
            html += `<div class="list-group-item d-flex align-items-center gap-2 py-2">
                <i class="bi bi-file-earmark text-primary"></i>
                <span class="small flex-fill">${f.name}</span>
                <span class="badge bg-light text-muted">${size}</span>
            </div>`;
        });
        html += '</div>';
        fileList.innerHTML = html;
    }

    // Loading state on submit
    document.getElementById('submitForm').addEventListener('submit', function(e) {
        const titleVal = title.value.trim();
        const descVal  = desc.value.trim();
        if (!titleVal || descVal.length < 20) { e.preventDefault(); return; }
        document.getElementById('btnText').classList.add('d-none');
        document.getElementById('btnSpinner').classList.remove('d-none');
        document.getElementById('submitBtn').disabled = true;
    });
</script>
@endpush
@endsection
