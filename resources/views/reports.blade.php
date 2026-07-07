@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Activity Reports</h2>
            <p class="text-muted">Review history, analytics, and export results for any date range.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border-start border-4 border-primary">
                <div class="card-body">
                    <p class="small-text-uppercase text-primary mb-2">Total records</p>
                    <h3 class="mb-0">{{ $total }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border-start border-4 border-success">
                <div class="card-body">
                    <p class="small-text-uppercase text-success mb-2">Completed</p>
                    <h3 class="mb-0">{{ $done }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border-start border-4 border-warning">
                <div class="card-body">
                    <p class="small-text-uppercase text-warning mb-2">Pending</p>
                    <h3 class="mb-0">{{ $pending }}</h3>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border-start border-4 border-info">
                <div class="card-body">
                    <p class="small-text-uppercase text-info mb-2">Completion rate</p>
                    <h3 class="mb-0">{{ $completionRate }}%</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 card-custom">
        <div class="card-body">
            <form method="GET" action="{{ route('reports') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $from->toDateString() }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $to->toDateString() }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('reports.export', ['start_date' => $from->toDateString(), 'end_date' => $to->toDateString()]) }}" class="btn btn-success w-100">Export CSV</a>
                </div>
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('reports', ['start_date' => now()->subDays(6)->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline-secondary btn-sm">Last 7 days</a>
                        <a href="{{ route('reports', ['start_date' => now()->subDays(29)->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline-secondary btn-sm">Last 30 days</a>
                        <a href="{{ route('reports', ['start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline-secondary btn-sm">This month</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-custom shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Activity History</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>User</th>
                        <th>Activity</th>
                        <th>Status</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->toDateString() }}</td>
                            <td>{{ $log->created_at->toTimeString() }}</td>
                            <td>{{ $log->user->name }}</td>
                            <td>{{ $log->activityDefinition->name }}</td>
                            <td>
                                <span class="badge bg-{{ $log->status == 'done' ? 'success' : 'warning text-dark' }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td>{{ $log->remark ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No records found for this date range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection