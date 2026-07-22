@extends('layouts.app')

@section('content')
<style>
    .card-custom {
        background-color: #232532 !important;
        border: 1px solid rgba(233, 233, 237, 0.16) !important;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }
    .btn-gold {
        color: #9184d9;
        border: 1px solid #9184d9;
        background: transparent;
    }
    .btn-gold:hover {
        background: rgba(145, 132, 217, 0.12);
        color: #9184d9;
    }
    .table {
        color: #e9e9ed !important;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(233, 233, 237, 0.04) !important;
    }
    .table th {
        background-color: #161826 !important;
        color: #a0a0a5 !important;
        border-bottom: 1px solid rgba(233, 233, 237, 0.16) !important;
    }
    .table td {
        border-bottom: 1px solid rgba(233, 233, 237, 0.08) !important;
    }
    .text-link {
        color: #9184d9 !important;
    }
    .badge-pending { background-color: rgba(255, 193, 7, 0.15); color: #ffc107; }
    .badge-rejected { background-color: rgba(220, 53, 69, 0.15); color: #dc3545; }
    .badge-resolved { background-color: rgba(40, 167, 69, 0.15); color: #28a745; }
    .badge-approved { background-color: rgba(0, 123, 255, 0.15); color: #007bff; }
</style>

@if (session('success'))
    <div class="alert alert-success mb-4" style="background-color: rgba(40, 167, 69, 0.15); color: #28a745; border: none;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger mb-4" style="background-color: rgba(220, 53, 69, 0.15); color: #dc3545; border: none;">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger mb-4" style="background-color: rgba(220, 53, 69, 0.15); color: #dc3545; border: none;">
        {{ $errors->first() }}
    </div>
@endif

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-3" style="color: #e9e9ed;">{{ __('New Request') }}</h5>
            <form action="{{ route('requests.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label small text-muted">{{ __('Source Language') }}</label>
                    <select class="form-select" name="source_lang_id" id="source_lang_id" required>
                        <option value="1">Arabic</option>
                        <option value="2">English</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted">{{ __('Target Language') }}</label>
                    <select class="form-select" name="target_lang_id" id="target_lang_id" required>
                        <option value="2" selected>English</option>
                        <option value="1">Arabic</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted">{{ __('Upload Document (PDF, DOCX - Max 20MB)') }}</label>
                    <input type="file" class="form-control" name="file" id="document" accept=".pdf,.docx" required>
                    <div id="fileError" class="alert alert-danger p-2 mt-2 small" style="display:none; background-color: rgba(220, 53, 69, 0.15); color: #dc3545; border: none;"></div>
                </div>

                <button type="submit" class="btn btn-gold w-100 py-2 fw-bold">{{ __('Submit Request') }}</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-3" style="color: #e9e9ed;">{{ __('My Requests') }}</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('File Name') }}</th>
                            <th>{{ __('Direction') }}</th>
                            <th>{{ __('Size') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $req)
                        <tr>
                            <td class="fw-bold">#{{ $req->request_id }}</td>
                            <td>
                                <a href="{{ route('requests.download', [$req->request_id, 'original']) }}" target="_blank" class="text-decoration-none text-link">
                                    {{ $req->original_file_name ?? basename($req->original_file_path) }}
                                </a>
                            </td>
                            <td>{{ $req->sourceLang->lang_name ?? '-' }} &rarr; {{ $req->targetLang->lang_name ?? '-' }}</td>
                            <td>{{ $req->file_size_mb }} MB</td>
                            <td>
                                @php
                                    $badgeClass = match($req->status_id) {
                                        1 => 'badge-pending',
                                        2 => 'badge-approved',
                                        3 => 'badge-rejected',
                                        4 => 'badge-resolved',
                                        default => 'badge-pending',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}"
                                    @if($req->status_id == 3 && $req->ManagerNote)
                                        data-bs-toggle="popover" data-bs-trigger="hover" title="{{ __('Manager Note') }}" data-bs-content="{{ $req->ManagerNote }}"
                                    @endif
                                >{{ __($req->status->status_name ?? 'Unknown') }}</span>
                            </td>
                            <td>{{ $req->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">{{ __('No requests yet. Submit your first one on the left.') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('uploadForm').addEventListener('submit', function(event) {
        const fileInput = document.getElementById('document');
        const errorBox = document.getElementById('fileError');

        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const fileSize = file.size / 1024 / 1024;
            const fileName = file.name;
            const fileExtension = fileName.split('.').pop().toLowerCase();

            if (fileSize > 20) {
                event.preventDefault();
                errorBox.innerText = "File size exceeds the 20MB limit.";
                errorBox.style.display = "block";
                return;
            }

            if (fileExtension !== 'pdf' && fileExtension !== 'docx') {
                event.preventDefault();
                errorBox.innerText = "Invalid file type. Only PDF and DOCX files are allowed.";
                errorBox.style.display = "block";
                return;
            }
        }
        errorBox.style.display = "none";
    });

    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    const popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    });
</script>
@endsection