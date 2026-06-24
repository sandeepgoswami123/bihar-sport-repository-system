@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rejected Applications</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Rejected Applications ({{ $rejectedAthletes->total() }})
            </h6>
        </div>
        <div class="card-body">
            @if($rejectedAthletes->count() > 0)
                <x-pagination-controls :paginator="$rejectedAthletes" position="top" />
                
                <!-- Bulk Actions -->
                <form id="bulkDeleteForm" method="POST" action="{{ route('admin.applications.rejected.bulk-delete') }}" onsubmit="return handleBulkDelete(event)">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <button type="button" id="selectAll" class="btn btn-sm btn-outline-primary">Select All</button>
                            <button type="button" id="deselectAll" class="btn btn-sm btn-outline-secondary">Deselect All</button>
                        </div>
                        <button type="submit" id="bulkDeleteBtn" class="btn btn-sm btn-danger" style="display: none;">Delete Selected</button>
                    </div>
                
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th><input type="checkbox" id="selectAllCheckbox"></th>
                                <th>Athlete</th>
                                <th>Phone</th>
                                <th>DOB</th>
                                <th>Gender</th>
                                <th>State</th>
                                <th>Documents</th>
                                <th>Sports</th>
                                <th>Unique ID</th>
                                <th>Status</th>
                                <th>Rejected Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rejectedAthletes as $athlete)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="athlete_ids[]" value="{{ $athlete->id }}" class="athlete-checkbox">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $athlete->name }}</div>
                                                <div class="text-muted small">{{ $athlete->email }}</div>
                                                @if($athlete->father_name)
                                                    <div class="text-muted small">S/O: {{ $athlete->father_name }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $athlete->formatted_phone ?? 'N/A' }}</td>
                                    <td>{{ $athlete->dob ? $athlete->dob->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $athlete->gender_display }}</td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-info">
                                                <i class="fas fa-id-card me-1"></i>{{ $athlete->getStateName() }}
                                            </span>
                                            @if($athlete->getSelectedStateName())
                                                <span class="badge bg-success">
                                                    <i class="fas fa-plus-circle me-1"></i>{{ $athlete->getSelectedStateName() }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($athlete->documents)
                                            @php
                                                $docs = $athlete->documents;
                                                $docCount = is_array($docs) ? count($docs) : 0;
                                            @endphp
                                            @if($docCount > 0)
                                                <span class="badge bg-success">
                                                    <i class="fas fa-file me-1"></i>{{ $docCount }} file{{ $docCount > 1 ? 's' : '' }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">No docs</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">No docs</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($athlete->sports)
                                            @php
                                                $sports = is_array($athlete->sports) ? $athlete->sports : json_decode($athlete->sports, true);
                                                $sportsCount = is_array($sports) ? count($sports) : 0;
                                            @endphp
                                            @if($sportsCount > 0)
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-trophy me-1"></i>{{ $sportsCount }} sport{{ $sportsCount > 1 ? 's' : '' }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">No sports</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">No sports</span>
                                        @endif
                                    </td>
                                    <td>{{ $athlete->unique_id ?? 'Not assigned' }}</td>
                                    <td>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Rejected
                                        </span>
                                    </td>
                                    <td>{{ $athlete->rejected_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.applications.rejected.show', $athlete->id) }}" class="btn btn-outline-info btn-sm" title="View Details">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        @can('athletes.manage')
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteRejectedAthlete({{ $athlete->id }})" title="Delete Record">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                </form>
                
                <x-pagination-controls :paginator="$rejectedAthletes" position="bottom" />
            @else
                <div class="text-center py-5">
                    <i class="fas fa-times-circle fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Rejected Applications</h5>
                    <p class="text-muted">No applications have been rejected.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const athleteCheckboxes = document.querySelectorAll('.athlete-checkbox');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const selectAllBtn = document.getElementById('selectAll');
    const deselectAllBtn = document.getElementById('deselectAll');

    function updateBulkDeleteButton() {
        const checkedBoxes = document.querySelectorAll('.athlete-checkbox:checked');
        bulkDeleteBtn.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            athleteCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkDeleteButton();
        });
    }

    athleteCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(athleteCheckboxes).every(cb => cb.checked);
            const noneChecked = Array.from(athleteCheckboxes).every(cb => !cb.checked);
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = !allChecked && !noneChecked;
            }
            
            updateBulkDeleteButton();
        });
    });

    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            athleteCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
            if (selectAllCheckbox) selectAllCheckbox.checked = true;
            updateBulkDeleteButton();
        });
    }

    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            athleteCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
            updateBulkDeleteButton();
        });
    }
});

function handleBulkDelete(event) {
    const checkedBoxes = document.querySelectorAll('.athlete-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one record to delete.');
        event.preventDefault();
        return false;
    }
    
    if (!confirm(`Are you sure you want to delete ${checkedBoxes.length} rejected athlete records?`)) {
        event.preventDefault();
        return false;
    }
    
    return true;
}

function deleteRejectedAthlete(athleteId) {
    if (confirm('Are you sure you want to delete this rejected athlete record?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/applications/rejected/${athleteId}`;
        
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