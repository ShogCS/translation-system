@extends('layouts.app')

@section('content')
<style>
    .card-custom {
        background-color: #232532 !important;
        border: 1px solid rgba(233, 233, 237, 0.16) !important;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }
    .btn-approve {
        color: #28a745;
        border: 1px solid #28a745;
        background: transparent;
    }
    .btn-approve:hover {
        background: rgba(40, 167, 69, 0.12);
        color: #28a745;
    }
    .btn-reject {
        color: #dc3545;
        border: 1px solid #dc3545;
        background: transparent;
    }
    .btn-reject:hover {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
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
    .badge-pending {
        background-color: rgba(255, 193, 7, 0.15);
        color: #ffc107;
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
                <h5 class="fw-bold m-0" style="color: #e9e9ed;">{{ __('Manager Approvals Workspace') }}</h5>
                <span class="badge bg-secondary">{{ $requests->count() }} {{ __('Pending Action Needed') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Employee') }}</th>
                            <th>{{ __('File Name') }}</th>
                            <th>{{ __('Direction') }}</th>
                            <th>{{ __('Size') }}</th>
                            <th>{{ __('Date Submitted') }}</th>
                            <th>{{ __('Manager Note') }}</th>
                            <th class="text-center">{{ __('Actions') }}</th>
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
                            <td>{{ $req->created_at->format('Y-m-d') }}</td>
                            <td>
                                <input type="text" form="reject-form-{{ $req->request_id }}" class="form-control form-control-sm" name="reason" placeholder="{{ __('Reason (required to reject)') }}">
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <form action="/requests/{{ $req->request_id }}/approve" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-approve px-3 fw-bold">{{ __('Approve') }}</button>
                                    </form>
                                    <form id="reject-form-{{ $req->request_id }}" action="/requests/{{ $req->request_id }}/reject" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-reject px-3 fw-bold">{{ __('Reject') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">{{ __('No pending requests right now.') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection