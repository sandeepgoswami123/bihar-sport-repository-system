@extends('layouts.admin')
@section('title', 'Athlete Logs')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 dark:text-white">Athlete Activity Logs</h1>
            <p class="mb-0 text-muted dark:text-gray-300">Track all Athlete actions and activities</p>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0 dark:text-white"><i class="fas fa-history me-2"></i>Activity History</h5>
        </div>
        <div class="card-body">
            <x-pagination-controls :paginator="$logs" position="top" />
            
            <!-- Filters -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Action</label>
                    <select name="action" class="form-select">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('admin.logs.athletes') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
            <!-- Bulk Actions -->
            <form id="bulkDeleteForm" method="POST" action="{{ route('admin.logs.athlete.bulk-delete') }}" onsubmit="return handleBulkDelete(event)">
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <button type="button" id="selectAll" class="btn btn-sm btn-outline-primary">Select All</button>
                        <button type="button" id="deselectAll" class="btn btn-sm btn-outline-secondary">Deselect All</button>
                    </div>
                    <button type="submit" id="bulkDeleteBtn" class="btn btn-sm btn-danger" style="display: none;">Delete Selected</button>
                </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th class="dark:text-white dark:border-gray-600"><input type="checkbox" id="selectAllCheckbox"></th>
                            <th class="dark:text-white dark:border-gray-600">Timestamp</th>
                            <th class="dark:text-white dark:border-gray-600">Athlete</th>
                            <th class="dark:text-white dark:border-gray-600">Action</th>
                            <th class="dark:text-white dark:border-gray-600">Entity</th>
                            <th class="dark:text-white dark:border-gray-600">Performed By</th>
                            <th class="dark:text-white dark:border-gray-600">Description</th>
                            <th class="dark:text-white dark:border-gray-600">Reason</th>
                            <th class="dark:text-white dark:border-gray-600">IP Address</th>
                            <th class="dark:text-white dark:border-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr class="dark:border-gray-600">
                                <td class="dark:border-gray-600">
                                    <input type="checkbox" name="log_ids[]" value="{{ $log->log_source }}_{{ $log->id }}" class="log-checkbox">
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    @php
                                        $timestamp = \Carbon\Carbon::parse($log->created_at)->setTimezone('Asia/Kolkata');
                                    @endphp
                                    <div class="fw-bold">{{ $timestamp->format('M d, Y') }}</div>
                                    <small class="text-muted dark:text-gray-400">{{ $timestamp->format('H:i:s') }} IST</small>
                                </td>
                                <td class="dark:border-gray-600">
                                    <div class="d-flex align-items-center">
                                        <div class="admin-avatar me-2" style="width: 30px; height: 30px; font-size: 0.7rem;">
                                            @if($log->log_source == 'athlete')
                                                A
                                            @elseif($log->log_source == 'super_admin')
                                                SA
                                            @else
                                                ST
                                            @endif
                                        </div>
                                        <div>
                                            @if($log->log_source == 'athlete')
                                                <div class="fw-bold dark:text-white">Athlete (ID: {{ $log->user_id }})</div>
                                                <small class="text-muted dark:text-gray-400">Self Action</small>
                                            @elseif($log->log_source == 'super_admin')
                                                <div class="fw-bold dark:text-white">Super Admin (ID: {{ $log->user_id }})</div>
                                                <small class="text-muted dark:text-gray-400">Admin Action</small>
                                            @else
                                                <div class="fw-bold dark:text-white">Federation Admin (ID: {{ $log->user_id }})</div>
                                                <small class="text-muted dark:text-gray-400">Federation Admin Action</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="dark:border-gray-600">
                                    <span class="badge bg-{{ 
                                        match($log->action) {
                                            'create' => 'success',
                                            'update' => 'primary',
                                            'delete' => 'danger',
                                            'login' => 'info',
                                            'logout' => 'secondary', 
                                            'enabled' => 'success',
                                            'disabled' => 'warning',
                                            'approve' => 'success',
                                            'reject' => 'danger',
                                            'suspend' => 'warning',
                                            'unsuspend' => 'success',
                                            'complete_profile' => 'info',
                                            'update_profile' => 'primary',
                                            'verify_kyc' => 'success',
                                            'reject_kyc' => 'danger',
                                            'go_back_step' => 'info',
                                            'send_first_reminder' => 'warning',
                                            'auto_reject' => 'danger',

                                            'contact_change_request' => 'warning',
                                            'contact_changed' => 'success',
                                            'profile_update_request' => 'info',
                                            'save_state_documents' => 'primary',
                                            'submit_for_approval' => 'info',
                                            default => 'light'
                                        }
                                    }}">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    <div class="fw-bold">{{ ucfirst(str_replace('_', ' ', $log->target_entity)) }}</div>
                                    <small class="text-muted dark:text-gray-400">ID: {{ $log->target_id }}</small>
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    @if($log->log_source == 'athlete')
                                        <div class="fw-bold">Self</div>
                                        <small class="text-muted dark:text-gray-400">Athlete Action</small>
                                    @elseif($log->log_source == 'super_admin')
                                        <div class="fw-bold">Super Admin</div>
                                        <small class="text-muted dark:text-gray-400">System Admin</small>
                                    @else
                                        <div class="fw-bold">Federation Admin</div>
                                        <small class="text-muted dark:text-gray-400">Regional Admin</small>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    {{ $log->description }}
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    {{ $log->reason ?? '-' }}
                                </td>
                                <td class="dark:border-gray-600 dark:text-white">
                                    <div>{{ $log->ip_address ?? '-' }}</div>
                                    @if($log->user_agent)
                                        <small class="text-muted dark:text-gray-400" title="{{ $log->user_agent }}">
                                            {{ Str::limit($log->user_agent, 30) }}
                                        </small>
                                    @endif
                                </td>
                                <td class="dark:border-gray-600">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteLog('{{ $log->log_source }}', {{ $log->id }})" title="Delete Log">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr class="dark:border-gray-600">
                                <td colspan="10" class="text-center text-muted dark:text-gray-400 py-4 dark:border-gray-600">
                                    <i class="fas fa-history fa-3x mb-3 d-block dark:text-gray-400"></i>
                                    No activity logs found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </form>
            
            <x-pagination-controls :paginator="$logs" position="bottom" />
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const logCheckboxes = document.querySelectorAll('.log-checkbox');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const selectAllBtn = document.getElementById('selectAll');
    const deselectAllBtn = document.getElementById('deselectAll');

    function updateBulkDeleteButton() {
        const checkedBoxes = document.querySelectorAll('.log-checkbox:checked');
        bulkDeleteBtn.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
    }

    selectAllCheckbox.addEventListener('change', function() {
        logCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkDeleteButton();
    });

    logCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(logCheckboxes).every(cb => cb.checked);
            const noneChecked = Array.from(logCheckboxes).every(cb => !cb.checked);
            
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = !allChecked && !noneChecked;
            
            updateBulkDeleteButton();
        });
    });

    selectAllBtn.addEventListener('click', function() {
        logCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        selectAllCheckbox.checked = true;
        updateBulkDeleteButton();
    });

    deselectAllBtn.addEventListener('click', function() {
        logCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        selectAllCheckbox.checked = false;
        selectAllCheckbox.indeterminate = false;
        updateBulkDeleteButton();
    });
});

function deleteLog(logSource, logId) {
    if (confirm('Are you sure you want to delete this log entry?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        
        if (logSource === 'athlete') {
            form.action = `/admin/logs/athlete/${logId}`;
        } else if (logSource === 'super_admin') {
            form.action = `/admin/logs/super-admin/${logId}`;
        } else if (logSource === 'state_admin') {
            form.action = `/admin/logs/federation-admin/${logId}`;
        }
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function handleBulkDelete(event) {
    const checkedBoxes = document.querySelectorAll('.log-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one log entry to delete.');
        event.preventDefault();
        return false;
    }
    
    if (!confirm(`Are you sure you want to delete ${checkedBoxes.length} log entries?`)) {
        event.preventDefault();
        return false;
    }
    
    return true;
}
</script>
@endsection