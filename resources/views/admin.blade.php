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
    .btn-danger-outline {
        color: #dc3545;
        border: 1px solid #dc3545;
        background: transparent;
    }
    .btn-danger-outline:hover {
        background: rgba(220, 53, 69, 0.12);
        color: #dc3545;
    }
    .table {
        color: #e9e9ed !important;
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
    .nav-tabs .nav-link {
        color: #a0a0a5;
        border: none;
        border-bottom: 2px solid transparent;
    }
    .nav-tabs .nav-link.active {
        color: #9184d9 !important;
        background: transparent !important;
        border-bottom: 2px solid #9184d9;
    }
</style>

@if (session('success'))
    <div class="alert alert-success mb-4" style="background-color: rgba(40, 167, 69, 0.15); color: #28a745; border: none;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger mb-4" style="background-color: rgba(220, 53, 69, 0.15); color: #dc3545; border: none;">
        {{ $errors->first() }}
    </div>
@endif

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#requestsTab">{{ __('All Requests') }}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#usersTab">{{ __('Manage Users') }}</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#logsTab">{{ __('Activity Log') }}</a>
    </li>
</ul>

<div class="tab-content">

    <div class="tab-pane fade show active" id="requestsTab">
        <div class="card card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0" style="color: #e9e9ed;">{{ __('System-Wide Requests') }}</h5>
                <span class="badge bg-secondary">{{ $allRequests->count() }} {{ __('Total') }}</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(255, 193, 7, 0.1); border: 1px solid rgba(255, 193, 7, 0.3);">
                        <div class="fs-3 fw-bold" style="color: #ffc107;">{{ $stats['pending'] }}</div>
                        <div class="small text-muted">{{ __('Pending') }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(0, 123, 255, 0.1); border: 1px solid rgba(0, 123, 255, 0.3);">
                        <div class="fs-3 fw-bold" style="color: #007bff;">{{ $stats['approved'] }}</div>
                        <div class="small text-muted">{{ __('Approved') }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(220, 53, 69, 0.1); border: 1px solid rgba(220, 53, 69, 0.3);">
                        <div class="fs-3 fw-bold" style="color: #dc3545;">{{ $stats['rejected'] }}</div>
                        <div class="small text-muted">{{ __('Rejected') }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 rounded-3 text-center" style="background: rgba(40, 167, 69, 0.1); border: 1px solid rgba(40, 167, 69, 0.3);">
                        <div class="fs-3 fw-bold" style="color: #28a745;">{{ $stats['resolved'] }}</div>
                        <div class="small text-muted">{{ __('Resolved') }}</div>
                    </div>
                </div>
            </div>

            <input type="text" id="requestSearch" class="form-control mb-3" placeholder="{{ __('Search by employee, file, or status...') }}">

            <div class="table-responsive">
                <table class="table align-middle" id="requestsTable">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Employee') }}</th>
                            <th>{{ __('File') }}</th>
                            <th>{{ __('Direction') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Submitted') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allRequests as $req)
                        <tr>
                            <td class="fw-bold">#{{ $req->request_id }}</td>
                            <td>{{ $req->submitter->full_name ?? $req->EmployeeName }}</td>
                            <td>
                                <a href="{{ route('requests.download', [$req->request_id, 'original']) }}" target="_blank" class="text-decoration-none text-link">
                                    {{ $req->original_file_name ?? basename($req->original_file_path) }}
                                </a>
                            </td>
                            <td>{{ $req->sourceLang->lang_name ?? '-' }} &rarr; {{ $req->targetLang->lang_name ?? '-' }}</td>
                            <td>
                                @php
                                    $badgeClass = match($req->status_id) {
                                        1 => 'badge-pending', 2 => 'badge-approved',
                                        3 => 'badge-rejected', 4 => 'badge-resolved',
                                        default => 'badge-pending',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ __($req->status->status_name ?? 'Unknown') }}</span>
                            </td>
                            <td>{{ $req->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">{{ __('No requests in the system yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="usersTab">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-custom p-4">
                    <h5 class="fw-bold mb-3" style="color: #e9e9ed;">{{ __('Add Employee') }}</h5>
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('Employee ID') }}</label>
                            <input type="text" name="employee_id" class="form-control" placeholder="EMP5001" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('Full Name') }}</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('Email') }}</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('Password') }}</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small text-muted">{{ __('Role') }}</label>
                            <select name="role_id" class="form-select" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->role_id }}">{{ $role->role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 fw-bold">{{ __('Create Employee') }}</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-custom p-4">
                    <h5 class="fw-bold mb-3" style="color: #e9e9ed;">{{ __('All Employees') }}</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>{{ __('Employee ID') }}</th>
                                    <th>{{ __('Full Name') }}</th>
                                    <th>{{ __('Email') }}</th>
                                    <th>{{ __('Role') }}</th>
                                    <th class="text-center">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $u)
                                <tr>
                                    <td class="fw-bold">{{ $u->employee_id }}</td>
                                    <td>{{ $u->full_name }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ $u->role->role_name ?? '-' }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.users.destroy', $u->employee_id) }}" method="POST" onsubmit="return confirm('Delete this employee?');" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger-outline px-3">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="logsTab">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-4" style="color: #e9e9ed;">{{ __('Activity Log') }}</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('Employee') }}</th>
                            <th>{{ __('Action') }}</th>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Timestamp') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activityLogs as $log)
                        <tr>
                            <td>{{ $log->employee->full_name ?? $log->employee_id }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->request_id ? '#' . $log->request_id : '-' }}</td>
                            <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">{{ __('No activity recorded yet.') }}</td></tr>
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
    document.getElementById('requestSearch').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#requestsTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>
@endsection