@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-globe me-2"></i>System Activity Logs</h5>
                </div>
                
                <div class="card-body">
                    <x-pagination-controls :paginator="$logs" position="top" />
                    
                    <!-- Filters -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">User Type</label>
                            <select name="user_type" class="form-select">
                                <option value="">All Types</option>
                                @foreach($userTypes as $type)
                                    <option value="{{ $type }}" {{ request('user_type') == $type ? 'selected' : '' }}>
                                        @if($type === 'state_admin')
                                            Federation Admin
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Action</label>
                            <select name="action" class="form-select">
                                <option value="">All Actions</option>
                                @foreach($actions as $action)
                                    <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                        {{ ucfirst($action) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">From Date</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">To Date</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filter</button>
                            <a href="{{ route('admin.logs.system-activity') }}" class="btn btn-outline-secondary">Clear</a>
                        </div>
                    </form>

                    <!-- Bulk Actions -->
                    <form id="bulkDeleteForm" method="POST" action="{{ route('admin.logs.system.bulk-delete') }}">
                        @csrf
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <button type="button" id="selectAll" class="btn btn-sm btn-outline-primary">Select All</button>
                                <button type="button" id="deselectAll" class="btn btn-sm btn-outline-secondary">Deselect All</button>
                            </div>
                            <button type="submit" id="bulkDeleteBtn" class="btn btn-sm btn-danger" style="display: none;" onclick="return confirm('Are you sure you want to delete selected logs?')">Delete Selected</button>
                        </div>

                    <!-- Logs Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAllCheckbox"></th>
                                    <th>Timestamp</th>
                                    <th>User Type</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Target</th>
                                    <th>Description</th>
                                    <th>IP Address</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    <tr>
                                        <td><input type="checkbox" name="log_ids[]" value="{{ $log->id }}" class="log-checkbox"></td>
                                        <td>{{ $log->created_at->setTimezone('Asia/Kolkata')->format('M d, Y H:i:s') }} IST</td>
                                        <td>
                                            <span class="badge bg-info">{{ $log->user_type_display }}</span>
                                        </td>
                                        <td>{{ $log->user_name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $log->action_badge }}">{{ ucfirst($log->action) }}</span>
                                        </td>
                                        <td>{{ $log->target_entity ? ucfirst(str_replace('_', ' ', $log->target_entity)) : '-' }}</td>
                                        <td>{{ $log->description ?: '-' }}</td>
                                        <td>{{ $log->ip_address ?: '-' }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteLog({{ $log->id }})" title="Delete Log">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No logs found</td>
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

function deleteLog(logId) {
    if (confirm('Are you sure you want to delete this log entry?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/logs/system/${logId}`;
        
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
</script>
@endsection