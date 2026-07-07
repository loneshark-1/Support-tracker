@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2 class="mb-1">Dashboard</h2>
            <p class="text-muted">Track today’s active support activities and handover readiness.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('handover') }}" class="btn btn-outline-primary me-2 mb-2">Handover</a>
            <a href="{{ route('reports') }}" class="btn btn-primary mb-2">Reports</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-custom summary-card border-start border-4 border-primary">
                <div class="card-body">
                    <div class="small-text-uppercase text-primary mb-2">Active activities</div>
                    <h3 class="mb-0" id="summary-totalActivities">{{ $totalActivities }}</h3>
                    <p class="text-muted mb-0">Tasks currently on the roster.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-custom summary-card border-start border-4 border-success">
                <div class="card-body">
                    <div class="small-text-uppercase text-success mb-2">Completed today</div>
                    <h3 class="mb-0" id="summary-completedToday">{{ $completedToday }}</h3>
                    <p class="text-muted mb-0">Tasks marked done today.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-custom summary-card border-start border-4 border-warning">
                <div class="card-body">
                    <div class="small-text-uppercase text-warning mb-2">Pending today</div>
                    <h3 class="mb-0" id="summary-pendingToday">{{ $pendingToday }}</h3>
                    <p class="text-muted mb-0">Tasks still waiting on updates.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-custom summary-card border-start border-4 border-danger">
                <div class="card-body">
                    <div class="small-text-uppercase text-danger mb-2">Handover risk</div>
                    <h3 class="mb-0" id="summary-handoverPending">{{ $handoverPending }}</h3>
                    <p class="text-muted mb-0">Tasks still needing attention.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-4">
            <div class="card card-custom summary-card border-start border-4 border-info">
                <div class="card-body">
                    <div class="small-text-uppercase text-info mb-2">Your updates</div>
                    <h3 class="mb-0" id="summary-myUpdatesToday">{{ $myUpdatesToday }}</h3>
                    <p class="text-muted mb-0">Times you updated activities today.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-8">
            <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Activity categories</h5>
                        <small class="text-muted">Breakdown of active task categories.</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        @foreach($categoryCounts as $category => $count)
                            <div class="col-6 col-md-4">
                                <div class="border rounded p-3 h-100 d-flex justify-content-between align-items-center">
                                    <span>{{ $category }}</span>
                                    <span class="badge bg-secondary">{{ $count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
    <div class="row gy-4 mb-4">
        <div class="col-12">
            <div class="card card-custom border-start border-4 border-secondary">
                <div class="card-header">
                    <h5 class="mb-0">Admin: Create activity</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('activity.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" placeholder="e.g. Monitoring">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Recurring</label>
                            <select name="recurring" class="form-select" required>
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                                <option value="none">None</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="2" class="form-control"></textarea>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" checked>
                                <label class="form-check-label" for="isActive">Active</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-secondary w-100">Create activity</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row gy-4">
        <div class="col-xl-6">
            <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Activity progress</h5>
                        <small class="text-muted">Today’s latest updates</small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>Status</th>
                                    <th>Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestTodayLogs as $log)
                                    <tr>
                                        <td>{{ $log->activityDefinition->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $log->status == 'done' ? 'success' : 'warning text-dark' }}">
                                                {{ ucfirst($log->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $log->created_at->format('H:i') }} by {{ $log->user->name }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No activity updates recorded yet today.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card card-custom h-100">
                <div class="card-header">
                    <h5 class="mb-0">Completion trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="completionChart" height="240"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4 mt-3">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row gap-3">
                    <div>
                        <h5 class="mb-0">Active task list</h5>
                        <small class="text-muted">Update status and remarks directly in the dashboard.</small>
                    </div>
                </div>
                <div class="card-body">
                    <div id="activity-feedback"></div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Task</th>
                                    <th>Description</th>
                                    <th>Latest status</th>
                                    <th style="min-width: 280px;">Quick update</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $activity)
                                    @php
                                        $lastLog = $latestTodayLogs->get($activity->id);
                                        $statusLabel = $lastLog ? ucfirst($lastLog->status) : 'Not updated';
                                        $badgeClass = $lastLog ? ($lastLog->status === 'done' ? 'success' : 'warning text-dark') : 'secondary';
                                    @endphp
                                    <tr data-activity-row="{{ $activity->id }}">
                                        <td>{{ $activity->name }}</td>
                                        <td>{{ $activity->description ?? 'No description' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $badgeClass }} activity-status-badge">
                                                {{ $statusLabel }}
                                            </span>
                                            @if($lastLog)
                                                <div class="small text-muted activity-updated-text">{{ $lastLog->created_at->format('H:i') }} by {{ $lastLog->user->name }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('activity.update') }}" method="POST" class="row gx-2 gy-2 align-items-center activity-update-form" data-activity-id="{{ $activity->id }}">
                                                @csrf
                                                <input type="hidden" name="activity_id" value="{{ $activity->id }}">
                                                <div class="col-12 col-md-5">
                                                    <input type="text" name="remark" class="form-control form-control-sm" placeholder="Add remark">
                                                </div>
                                                <div class="col-6 col-md-3">
                                                    <button type="submit" name="status" value="done" class="btn btn-sm btn-success w-100">Done</button>
                                                </div>
                                                <div class="col-6 col-md-3">
                                                    <button type="submit" name="status" value="pending" class="btn btn-sm btn-warning w-100 text-dark">Pending</button>
                                                </div>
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
</div>
@endsection

@push('scripts')
<script>
    async function renderCompletionChart() {
        try {
            const response = await fetch('{{ url('/api/stats') }}');
            const data = await response.json();
            const labels = data.map(item => item.date).reverse();
            const totals = data.map(item => Number(item.total)).reverse();
            const percent = data.map(item => item.total ? Math.round((item.completed / item.total) * 100) : 0).reverse();

            const ctx = document.getElementById('completionChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Completion %',
                            data: percent,
                            borderColor: '#198754',
                            backgroundColor: 'rgba(25, 135, 84, 0.2)',
                            fill: true,
                            tension: 0.3,
                        },
                        {
                            label: 'Total logs',
                            data: totals,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.2)',
                            tension: 0.3,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Unable to render completion chart', error);
        }
    }

    function createFeedback(message, type = 'success') {
        const feedback = document.getElementById('activity-feedback');
        if (!feedback) return;

        feedback.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
    }

    async function handleActivityUpdateForms() {
        const forms = document.querySelectorAll('.activity-update-form');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!forms.length || !csrfToken) {
            return;
        }

        forms.forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const submitter = event.submitter || form.querySelector('button[type=submit]');
                const formData = new FormData(form);
                const activityId = form.dataset.activityId;

                submitter.disabled = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    if (!response.ok) {
                        const errorJson = await response.json();
                        createFeedback(errorJson.message || 'Unable to save activity update.', 'danger');
                        return;
                    }

                    const data = await response.json();
                    const row = document.querySelector(`[data-activity-row="${activityId}"]`);
                    const badge = row?.querySelector('.activity-status-badge');
                    const updatedText = row?.querySelector('.activity-updated-text');

                    if (badge) {
                        badge.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
                        badge.className = `badge bg-${data.status === 'done' ? 'success' : 'warning text-dark'} activity-status-badge`;
                    }

                    if (updatedText) {
                        updatedText.textContent = `${data.updated_at} by ${data.updated_by}`;
                    } else if (row) {
                        const statusCell = row.querySelector('td:nth-child(3)');
                        if (statusCell) {
                            const div = document.createElement('div');
                            div.className = 'small text-muted activity-updated-text';
                            div.textContent = `${data.updated_at} by ${data.updated_by}`;
                            statusCell.appendChild(div);
                        }
                    }

                    if (data.totals) {
                        document.getElementById('summary-completedToday').textContent = data.totals.completedToday;
                        document.getElementById('summary-pendingToday').textContent = data.totals.pendingToday;
                        document.getElementById('summary-handoverPending').textContent = data.totals.handoverPending;
                        document.getElementById('summary-myUpdatesToday').textContent = data.totals.myUpdatesToday;
                    }

                    createFeedback(data.message || 'Activity updated successfully.', 'success');
                } catch (error) {
                    createFeedback('Unable to save activity update. Please try again.', 'danger');
                    console.error(error);
                } finally {
                    submitter.disabled = false;
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderCompletionChart();
        handleActivityUpdateForms();
    });
</script>
@endpush

