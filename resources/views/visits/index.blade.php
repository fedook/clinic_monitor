@extends('layouts.app')
@section('page-title', 'Visits')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0 fw-semibold">All Visits</h6>
        <a href="{{ route('visits.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> New Visit
        </a>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search patient..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['Scheduled','Completed','Cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control form-control-sm"
                       value="{{ request('date') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-secondary w-100">Filter</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Patient</th><th>Doctor</th>
                        <th>Date</th><th>Reason</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visits as $visit)
                    <tr>
                        <td>{{ $visit->id }}</td>
                        <td>{{ $visit->patient->full_name }}</td>
                        <td>{{ $visit->doctor->full_name }}</td>
                        <td>{{ $visit->visit_date->format('M d, Y') }}</td>
                        <td>{{ Str::limit($visit->reason_for_visit, 25) }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($visit->status) }}">
                                {{ $visit->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('visits.show', $visit) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('visits.edit', $visit) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('visits.destroy', $visit) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this visit?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No visits found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $visits->withQueryString()->links() }}</div>
</div>
@endsection