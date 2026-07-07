@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Handover Mode</h2>
            <p class="text-muted">Pending items that still need attention before the next shift.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="card card-custom border-start border-4 border-warning">
                <div class="card-body">
                    <div class="small-text-uppercase text-warning mb-2">Pending items</div>
                    <h3 class="mb-0">{{ count($pendingItems) }}</h3>
                    <p class="text-muted mb-0">Tasks still pending for handover.</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card card-custom border-start border-4 border-info">
                <div class="card-body">
                    <div class="small-text-uppercase text-info mb-2">Last update</div>
                    <h3 class="mb-0">Real-time status</h3>
                    <p class="text-muted mb-0">Review the latest activity remarks before shift change.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Pending Tasks</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-warning">
                    <tr>
                        <th>Activity</th>
                        <th>Description</th>
                        <th>Last Updated By</th>
                        <th>Last Updated Time</th>
                        <th>Previous Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingItems as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item['activity']->name }}</td>
                            <td>{{ $item['activity']->description ?? '-' }}</td>
                            <td>{{ $item['last_updated_by'] }}</td>
                            <td>
                                @if($item['last_update'])
                                    {{ $item['last_update']->created_at->format('H:i:s') }}
                                @else
                                    <span class="text-muted">Not started</span>
                                @endif
                            </td>
                            <td>
                                @if($item['last_update'] && $item['last_update']->remark)
                                    {{ $item['last_update']->remark }}
                                @else
                                    <span class="text-muted">No remark</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div>
                                    <h5 class="text-success">🎉 All tasks completed!</h5>
                                    <p class="text-muted">No pending activities to hand over.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection