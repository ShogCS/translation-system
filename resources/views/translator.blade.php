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

<div class="row">
    <div class="col-12">
        <div class="card card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0" style="color: #e9e9ed;">{{ __('Translator Workspace') }}</h5>
                <span class="badge bg-secondary">{{ $requests->count() }} {{ __('Ready for Translation') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Employee') }}</th>
                            <th>{{ __('Original File') }}</th>
                            <th>{{ __('Direction') }}</th>
                            <th>{{ __('Size') }}</th>
                            <th>{{ __('Approved Date') }}</th>
                            <th>{{ __('Upload Translation') }}</th>
                            <th class="text-center">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $req)
                        <tr>
                            <td class="fw-bold">#{{ $req->request_id }}</td>
                            <td>{{ $req->submitter->full_name ?? $req->EmployeeName }}</td>
                            <td>
                                <a href="{{ route('requests.download', [$req->request_id, 'original']) }}" target="_blank" class="text-decoration-none text-link">
                                    {{ $req->original_file_name ?? basename($req->original_file_path) }}
                                </a>
                            </td>
                            <td>{{ $req->sourceLang->lang_name ?? '-' }} &rarr; {{ $req->targetLang->lang_name ?? '-' }}</td>
                            <td>{{ $req->file_size_mb }} MB</td>
                            <td>{{ $req->Action_Date ? $req->Action_Date->format('Y-m-d') : '-' }}</td>
                            <td>
                                <input type="file" form="translate-form-{{ $req->request_id }}" name="translated_file" class="form-control form-control-sm" accept=".pdf,.docx" required>
                            </td>
                            <td class="text-center">
                                <form id="translate-form-{{ $req->request_id }}" action="/requests/{{ $req->request_id }}/translate" method="POST" enctype="multipart/form-data" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-gold px-3 fw-bold">{{ __('Resolve') }}</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">{{ __('No approved requests waiting for translation right now.') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection