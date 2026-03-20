@extends('layouts.app')
@section('title', 'Submit Project - ProjectFlow')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('projects.index') }}" class="text-decoration-none">Projects</a></li>
<li class="breadcrumb-item active">New Project</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:16px">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <h5 class="fw-700 mb-1" style="color:#1e1b4b">
                        <i class="bi bi-folder-plus me-2" style="color:#4f46e5"></i>Submit New Project
                    </h5>
                    <p class="text-muted small mb-0">Fill in the details below to submit your project for review.</p>
                </div>

                <!-- Progress Bar -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Form Completion</span>
                        <span id="completionText">0%</span>
                    </div>
                    <div class="progress" style="height:6px;border-radius:3px">
                        <div id="completionBar" class="progress-bar" style="width:0%;background:#4f46e5;transition:width 0.3s"></div>
                    </div>
                </div>

                <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data"
                      id="projectForm" novalidate>
                    @csrf

                    <!-- Title -->
                    <div class="mb-4">
                        <label class="form-label">Project Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="titleField"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Enter a clear, descriptive project title"
                               value="{{ old('title') }}" required maxlength="255">
                        <div class="d-flex justify-content-between mt-1">
                            <div class="invalid-feedback d-block" id="titleError" style="display:none!important"></div>
                            @error('title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <small class="text-muted ms-auto"><span id="titleCount">0</span>/255</small>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="form-label">Project Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="descField"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="5" placeholder="Describe your project in detail — goals, approach, expected outcomes..."
                                  required maxlength="5000">{{ old('description') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <div id="descError" class="text-danger small" style="display:none"></div>
                            @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
                            <small class="text-muted ms-auto"><span id="descCount">0</span>/5000</small>
                        </div>
                    </div>

                    <!-- File Upload -->
                    <div class="mb-4">
                        <label class="form-label">Attachments</label>
                        <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()">
                            <input type="file" name="files[]" id="fileInput" multiple class="d-none"
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip,.txt">
                            <i class="bi bi-cloud-upload mb-2 d-block"></i>
                            <p class="mb-1 fw-semibold" style="color:#475569">Drop files here or click to browse</p>
                            <p class="text-muted small mb-0">PDF, DOC, DOCX, XLS, PNG, JPG, ZIP — Max 10MB each, up to 5 files</p>
                        </div>

                        <!-- File List -->
                        <div id="fileList" class="mt-3" style="display:none">
                            <div class="small fw-semibold text-muted mb-2">Selected Files:</div>
                            <div id="fileItems"></div>
                        </div>
                        @error('files.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tags (optional) -->
                    <div class="mb-4">
                        <label class="form-label">Tags <span class="text-muted small fw-normal">(Optional)</span></label>
                        <input type="text" name="tags" class="form-control"
                               placeholder="e.g. web, mobile, research (comma-separated)"
                               value="{{ old('tags') }}">
                        <div class="form-text small text-muted">Add relevant tags to help categorize your project.</div>
                    </div>

                    <!-- Notice -->
                    <div class="alert border-0 mb-4" style="background:#eef2ff;border-radius:10px">
                        <div class="d-flex gap-2">
                            <i class="bi bi-info-circle-fill" style="color:#4f46e5;margin-top:2px"></i>
                            <div>
                                <div class="small fw-semibold" style="color:#1e1b4b">Submission Note</div>
                                <div class="small text-muted">Your project will be reviewed by an admin. You'll receive an email notification once a decision is made.</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('projects.index') }}" class="btn btn-light px-4" style="border-radius:8px">
                            Cancel
                        </a>
                        <button type="submit" class="btn px-5" id="submitBtn"
                                style="background:#4f46e5;color:#fff;border-radius:8px;font-weight:600">
                            <span id="submitText"><i class="bi bi-send me-2"></i>Submit Project</span>
                            <span id="submitSpinner" class="d-none">
                                <span class="spinner-border spinner-border-sm me-2"></span>Submitting...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const titleField = document.getElementById('titleField');
const descField  = document.getElementById('descField');
const fileInput  = document.getElementById('fileInput');
const uploadZone = document.getElementById('uploadZone');
let selectedFiles = [];

// Character counters + completion
function updateCompletion() {
    let filled = 0;
    if (titleField.value.trim().length >= 3) filled++;
    if (descField.value.trim().length >= 10) filled++;
    const pct = Math.round((filled / 2) * 100);
    document.getElementById('completionBar').style.width = pct + '%';
    document.getElementById('completionText').textContent = pct + '%';
    document.getElementById('completionBar').style.background = pct === 100 ? '#22c55e' : '#4f46e5';
}

titleField.addEventListener('input', function() {
    document.getElementById('titleCount').textContent = this.value.length;
    const err = document.getElementById('titleError');
    if (this.value.trim().length < 3 && this.value.length > 0) {
        err.textContent = 'Title must be at least 3 characters.';
        err.style.display = 'block';
        this.classList.add('is-invalid');
    } else {
        err.style.display = 'none';
        this.classList.remove('is-invalid');
    }
    updateCompletion();
});

descField.addEventListener('input', function() {
    document.getElementById('descCount').textContent = this.value.length;
    const err = document.getElementById('descError');
    if (this.value.trim().length < 10 && this.value.length > 0) {
        err.textContent = 'Description must be at least 10 characters.';
        err.style.display = 'block';
        this.classList.add('is-invalid');
    } else {
        err.style.display = 'none';
        this.classList.remove('is-invalid');
    }
    updateCompletion();
});

// File Drag & Drop
uploadZone.addEventListener('dragover', e => { e.preventDefault(); uploadZone.classList.add('dragover'); });
uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
uploadZone.addEventListener('drop', e => {
    e.preventDefault();
    uploadZone.classList.remove('dragover');
    handleFiles(Array.from(e.dataTransfer.files));
});

fileInput.addEventListener('change', function() {
    handleFiles(Array.from(this.files));
});

function handleFiles(files) {
    const maxSize = 10 * 1024 * 1024;
    const allowed = ['pdf','doc','docx','xls','xlsx','png','jpg','jpeg','zip','txt'];

    files.forEach(file => {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!allowed.includes(ext)) { toastr.error(`${file.name}: unsupported file type.`); return; }
        if (file.size > maxSize) { toastr.error(`${file.name}: exceeds 10MB limit.`); return; }
        if (selectedFiles.length >= 5) { toastr.warning('Maximum 5 files allowed.'); return; }
        if (!selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
            selectedFiles.push(file);
        }
    });
    renderFileList();
    updateFileInput();
}

function renderFileList() {
    const container = document.getElementById('fileItems');
    const listDiv = document.getElementById('fileList');
    if (!selectedFiles.length) { listDiv.style.display = 'none'; return; }
    listDiv.style.display = 'block';
    container.innerHTML = selectedFiles.map((f, i) => {
        const icons = { pdf:'bi-file-pdf text-danger', doc:'bi-file-word text-primary',
                        docx:'bi-file-word text-primary', xls:'bi-file-excel text-success',
                        xlsx:'bi-file-excel text-success', png:'bi-file-image text-info',
                        jpg:'bi-file-image text-info', jpeg:'bi-file-image text-info',
                        zip:'bi-file-zip text-warning', txt:'bi-file-text text-secondary' };
        const ext = f.name.split('.').pop().toLowerCase();
        const icon = icons[ext] || 'bi-file text-muted';
        const size = f.size > 1024*1024 ? (f.size/1024/1024).toFixed(1)+' MB' : Math.round(f.size/1024)+' KB';
        return `<div class="d-flex align-items-center justify-content-between p-2 mb-1 rounded" style="background:#f8fafc;border:1px solid #e2e8f0">
            <div class="d-flex align-items-center gap-2">
                <i class="bi ${icon} fs-5"></i>
                <div>
                    <div class="small fw-semibold">${f.name}</div>
                    <div class="text-muted" style="font-size:0.7rem">${size}</div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-light text-danger p-1" onclick="removeFile(${i})">
                <i class="bi bi-x"></i>
            </button>
        </div>`;
    }).join('');
}

function removeFile(i) {
    selectedFiles.splice(i, 1);
    renderFileList();
    updateFileInput();
}

function updateFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    fileInput.files = dt.files;
}

// Submit
document.getElementById('projectForm').addEventListener('submit', function(e) {
    let valid = true;
    if (titleField.value.trim().length < 3) {
        titleField.classList.add('is-invalid');
        valid = false;
    }
    if (descField.value.trim().length < 10) {
        descField.classList.add('is-invalid');
        valid = false;
    }
    if (!valid) {
        e.preventDefault();
        toastr.error('Please fix the errors before submitting.');
        return;
    }
    document.getElementById('submitText').classList.add('d-none');
    document.getElementById('submitSpinner').classList.remove('d-none');
    document.getElementById('submitBtn').disabled = true;
});

// Initialize counts
document.getElementById('titleCount').textContent = titleField.value.length;
document.getElementById('descCount').textContent = descField.value.length;
updateCompletion();
</script>
@endpush
