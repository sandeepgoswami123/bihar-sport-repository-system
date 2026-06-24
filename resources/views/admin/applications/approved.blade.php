@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 dark:text-white">Approved Applications</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary dark:text-blue-400">
                Approved Applications ({{ $approvedAthletes->total() }})
            </h6>
        </div>
        <div class="card-body">
            @if($approvedAthletes->count() > 0)
                <x-pagination-controls :paginator="$approvedAthletes" position="top" />
                
                <!-- Bulk Actions -->
                <form id="bulkDeleteForm" method="POST" action="{{ route('admin.applications.approved.bulk-delete') }}" onsubmit="return handleBulkDelete(event)">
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
                        <thead class="table-light dark:bg-gray-800">
                            <tr>
                                <th class="dark:text-white dark:border-gray-600"><input type="checkbox" id="selectAllCheckbox"></th>
                                <th class="dark:text-white dark:border-gray-600">Athlete</th>
                                <th class="dark:text-white dark:border-gray-600">Phone</th>
                                <th class="dark:text-white dark:border-gray-600">DOB</th>
                                <th class="dark:text-white dark:border-gray-600">Gender</th>
                                <th class="dark:text-white dark:border-gray-600">State</th>
                                <th class="dark:text-white dark:border-gray-600">Documents</th>
                                <th class="dark:text-white dark:border-gray-600">Sports</th>
                                <th class="dark:text-white dark:border-gray-600">Unique ID</th>
                                <th class="dark:text-white dark:border-gray-600">Status</th>
                                <th class="dark:text-white dark:border-gray-600">KYC Status</th>
                                <th class="dark:text-white dark:border-gray-600">Approval Details</th>
                                <th class="dark:text-white dark:border-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approvedAthletes as $athlete)
                                <tr class="dark:border-gray-600">
                                    <td class="dark:border-gray-600">
                                        <input type="checkbox" name="athlete_ids[]" value="{{ $athlete->id }}" class="athlete-checkbox">
                                    </td>
                                    <td class="dark:border-gray-600">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fw-bold dark:text-white">{{ $athlete->name }}</div>
                                                <div class="text-muted small dark:text-gray-400">{{ $athlete->email }}</div>
                                                @if($athlete->father_name)
                                                    <div class="text-muted small dark:text-gray-400">S/O: {{ $athlete->father_name }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="dark:border-gray-600 dark:text-white">
                                        {{ $athlete->formatted_phone ?? 'N/A' }}
                                    </td>
                                    <td class="dark:border-gray-600 dark:text-white">
                                        {{ $athlete->dob ? $athlete->dob->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="dark:border-gray-600 dark:text-white">
                                        {{ $athlete->gender_display }}
                                    </td>
                                    <td class="dark:border-gray-600 dark:text-white">
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-info">
                                                <i class="fas fa-id-card me-1"></i>{{ $athlete->getStateName() ?? 'N/A' }}
                                            </span>
                                            @if($athlete->getSelectedStateName())
                                                <span class="badge bg-success">
                                                    <i class="fas fa-plus-circle me-1"></i>{{ $athlete->getSelectedStateName() }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="dark:border-gray-600 dark:text-white">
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
                                    <td class="dark:border-gray-600 dark:text-white">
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
                                    <td class="dark:border-gray-600 dark:text-white">
                                        {{ $athlete->unique_id ?? 'Not assigned' }}
                                    </td>
                                    <td class="dark:border-gray-600">{!! $athlete->status_badge !!}</td>
                                    <td class="dark:border-gray-600">
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>{{ ucfirst($athlete->aadhaar_status) }}
                                        </span>
                                    </td>
                                    <td class="dark:border-gray-600">
                                        <div class="d-flex flex-column">
                                            @if($athlete->approver)
                                                <small class="text-muted dark:text-gray-300 fw-bold">
                                                    <i class="fas fa-user me-1"></i>
                                                    @if(false)
                                                        {{ $athlete->approver->getStateName() }} Admin
                                                    @elseif(false)
                                                        Super Admin
                                                    @else
                                                        {{ $athlete->approver->name }}
                                                    @endif
                                                </small>
                                            @endif
                                            @if($athlete->approved_at)
                                                <small class="text-muted dark:text-gray-400">
                                                    <i class="fas fa-calendar me-1"></i>{{ $athlete->approved_at->format('M d, Y H:i') }}
                                                </small>
                                            @else
                                                <small class="text-muted dark:text-gray-400">{{ $athlete->updated_at->format('M d, Y') }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="dark:border-gray-600">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.athlete-management.athletes.edit', $athlete) }}" class="btn btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @can('athletes.manage')
                                                <button type="button" class="btn btn-outline-danger" onclick="deleteApprovedAthlete({{ $athlete->id }})" title="Delete Athlete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                </form>
                
                <x-pagination-controls :paginator="$approvedAthletes" position="bottom" />
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-muted dark:text-gray-400 mb-3"></i>
                    <h5 class="text-muted dark:text-gray-300">No Approved Applications</h5>
                    <p class="text-muted dark:text-gray-400">No applications have been approved yet.</p>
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
        alert('Please select at least one athlete to delete.');
        event.preventDefault();
        return false;
    }
    
    if (!confirm(`Are you sure you want to delete ${checkedBoxes.length} approved athletes?`)) {
        event.preventDefault();
        return false;
    }
    
    return true;
}

function deleteApprovedAthlete(athleteId) {
    if (confirm('Are you sure you want to delete this approved athlete?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/applications/approved/${athleteId}`;
        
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