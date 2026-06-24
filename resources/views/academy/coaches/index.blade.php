@extends('academy.layouts.app')

@section('title', 'Coaches')
@section('page-title', 'Coaches')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        border-radius: 8px;
    }
    .table {
        min-width: 1200px;
        margin-bottom: 0;
    }
    .table th {
        white-space: nowrap;
        font-weight: 600;
        background: #f8f9fa;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .table td {
        white-space: nowrap;
        vertical-align: middle;
    }
    .table td:last-child,
    .table th:last-child {
        position: relative;
        right: 0;
        background: white;
        box-shadow: -2px 0 5px rgba(0,0,0,0.05);
    }
    .table th:last-child {
        background: #f8f9fa;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0"><i class="fas fa-whistle me-2"></i>Coaches</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCoachModal">
                            <i class="fas fa-plus me-2"></i>Add Coach
                        </button>
                    </div>
                </div>
                
                <!-- Search and Filter -->
                <div class="row mt-3">
                    <div class="col-md-8">
                        <form method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control me-2" placeholder="Search by name, unique ID, or mobile" value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form method="GET">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'joined' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'not-joined' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Unique ID</th>
                                <th>Name</th>
                                <th>Discipline</th>
                                <th>Gender</th>
                                <th>Mobile</th>
                                <th>State</th>
                                <th>DOJ</th>
                                <th>Period Upto</th>
                                <th>Academy Type</th>
                                <th>Location Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($academyCoaches as $coach)
                                <tr>
                                    <td><a href="javascript:void(0)" onclick="viewCoachDetails('{{ $coach->unique_id }}')" class="text-primary fw-semibold" style="cursor: pointer;">{{ $coach->unique_id }}</a></td>
                                    <td>{{ $coach->name }}</td>
                                    <td>
                                        @if($coach->discipline && is_array($coach->discipline))
                                            @foreach($coach->discipline as $disc)
                                                <span class="badge bg-secondary me-1">{{ $academy->sports_list_names[$disc] ?? $disc }}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>{{ ucfirst($coach->gender) }}</td>
                                    <td>{{ $coach->mobile }}</td>
                                    <td>{{ $coach->state->name ?? 'N/A' }}</td>
                                    <td>{{ $coach->doj->format('d/m/Y') }}</td>
                                    <td>{{ $coach->period_upto->format('d/m/Y') }}</td>
                                    <td>{{ ucfirst(str_replace('-', ' ', $coach->academy_type)) }}</td>
                                    <td>{{ ucfirst($coach->location_category) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $coach->status === 'active' ? 'success' : 'warning' }}">
                                            {{ ucfirst(str_replace('-', ' ', $coach->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($coach->transferred_from_academy_id)
                                            <span class="badge bg-info">{{ $coach->transferredFromAcademy->unique_id ?? 'N/A' }}</span>
                                        @endif
                                        <a href="{{ route('academy.coaches.view', $coach->id) }}" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editCoach({{ $coach->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="transferCoach({{ $coach->id }})" title="Transfer">
                                            <i class="fas fa-exchange-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteCoach({{ $coach->id }})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No coaches registered yet.</p>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCoachModal">
                                            <i class="fas fa-plus me-2"></i>Add First Coach
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Coach Modal -->
<div class="modal fade" id="addCoachModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Coach</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addCoachForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unique_id" class="form-label">Coach Unique ID</label>
                            <select class="form-select" id="unique_id" name="unique_id" required>
                                <option value="">Select Coach</option>
                            </select>
                            <div class="mt-2">
                                <input type="text" class="form-control" id="search_unique_id" placeholder="Or search by unique ID">
                            </div>
                            <div id="coachSearchResult" class="mt-2"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="coach_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="coach_name" name="name" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="discipline" class="form-label">Discipline</label>
                            <select class="form-select" id="discipline" name="discipline[]" multiple required>
                                @foreach($academy->sports_list_names as $key => $sport)
                                    <option value="{{ $key }}">{{ $sport }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple disciplines</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="state" class="form-label">State</label>
                            <select class="form-select" id="state" name="state" required>
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="doj" class="form-label">Date of Joining</label>
                            <input type="date" class="form-control" id="doj" name="doj" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="period_upto" class="form-label">Period Upto</label>
                            <input type="date" class="form-control" id="period_upto" name="period_upto" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="academy_type" class="form-label">Academy Type</label>
                            <select class="form-select" id="academy_type" name="academy_type" required>
                                <option value="">Select Type</option>
                                <option value="residential">Residential</option>
                                <option value="non-residential">Non Residential</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="location_category" class="form-label">Location Category</label>
                            <select class="form-select" id="location_category" name="location_category" required>
                                <option value="">Select Location</option>
                                <option value="urban">Urban</option>
                                <option value="rural">Rural</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addCoachForm" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Coach
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $academyCoaches->appends(request()->query())->links() }}
</div>

<!-- View Coach Details Modal -->
<div class="modal fade" id="viewCoachModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2653c3 0%, #1e40af 100%); color: white;">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Coach Profile Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body p-0" id="coachDetailsContent" style="max-height: 80vh; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Coach Modal -->
<div class="modal fade" id="editCoachModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Coach</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editCoachForm">
                    <input type="hidden" id="edit_coach_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unique ID</label>
                            <select class="form-select" id="edit_unique_id" name="unique_id" required>
                                <option value="">Select Coach</option>
                            </select>
                            <div class="mt-2">
                                <input type="text" class="form-control" id="edit_search_unique_id" placeholder="Or search by unique ID">
                            </div>
                            <div id="editCoachSearchResult" class="mt-2"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discipline</label>
                            <select class="form-select" id="edit_discipline" name="discipline[]" multiple required>
                                @foreach($academy->sports_list_names as $key => $sport)
                                    <option value="{{ $key }}">{{ $sport }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" id="edit_gender" name="gender" required>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="tel" class="form-control" id="edit_mobile" name="mobile" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <select class="form-select" id="edit_state" name="state" required>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">DOJ</label>
                            <input type="date" class="form-control" id="edit_doj" name="doj" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Period Upto</label>
                            <input type="date" class="form-control" id="edit_period_upto" name="period_upto" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Academy Type</label>
                            <select class="form-select" id="edit_academy_type" name="academy_type" required>
                                <option value="residential">Residential</option>
                                <option value="non-residential">Non Residential</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location Category</label>
                            <select class="form-select" id="edit_location_category" name="location_category" required>
                                <option value="urban">Urban</option>
                                <option value="rural">Rural</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editCoachForm" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Load coaches list on page load
document.addEventListener('DOMContentLoaded', function() {
    loadCoachesList();
});

function loadCoachesList() {
    fetch('/api/athletes/list?user_role=coach')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('unique_id');
                select.innerHTML = '<option value="">Select Coach</option>';
                data.athletes.forEach(athlete => {
                    const option = document.createElement('option');
                    option.value = athlete.unique_id;
                    option.textContent = `${athlete.unique_id} - ${athlete.name}`;
                    option.dataset.name = athlete.name;
                    option.dataset.gender = athlete.gender;
                    option.dataset.mobile = athlete.mobile;
                    option.dataset.stateId = athlete.state_id;
                    select.appendChild(option);
                });
            }
        });
}

// Auto-populate name when coach is selected from dropdown
document.getElementById('unique_id').addEventListener('change', function() {
    const select = this;
    const selectedOption = select.options[select.selectedIndex];
    const name = selectedOption.dataset.name || '';
    const gender = selectedOption.dataset.gender || '';
    const mobile = selectedOption.dataset.mobile || '';
    const stateId = selectedOption.dataset.stateId || '';
    
    document.getElementById('coach_name').value = name;
    if (gender) document.getElementById('gender').value = gender;
    if (mobile) document.getElementById('mobile').value = mobile;
    if (stateId) document.getElementById('state').value = stateId;
    document.getElementById('coachSearchResult').innerHTML = '';
});

// Search coach by unique ID (manual search)
document.getElementById('search_unique_id').addEventListener('input', function() {
    const uniqueId = this.value.trim();
    const resultDiv = document.getElementById('coachSearchResult');
    
    if (!uniqueId) {
        resultDiv.innerHTML = '';
        return;
    }
    
    if (uniqueId.length < 3) {
        return;
    }
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=coach`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                document.getElementById('unique_id').value = data.athlete.unique_id;
                document.getElementById('coach_name').value = data.athlete.name;
                if (data.athlete.gender) document.getElementById('gender').value = data.athlete.gender;
                if (data.athlete.mobile) document.getElementById('mobile').value = data.athlete.mobile;
                if (data.athlete.state_id) document.getElementById('state').value = data.athlete.state_id;
                resultDiv.innerHTML = `<div class="alert alert-success alert-sm"><i class="fas fa-check"></i> Found: ${data.athlete.name}</div>`;
            } else {
                resultDiv.innerHTML = '<div class="alert alert-danger alert-sm"><i class="fas fa-times"></i> Not found</div>';
            }
        })
        .catch(error => {
            resultDiv.innerHTML = '<div class="alert alert-danger alert-sm">Error searching</div>';
        });
});

// Form submission
document.getElementById('addCoachForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("academy.coaches.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', '✅ Success', data.message); setTimeout(() => location.reload(), 1000);
            location.reload(); // Reload to show new coach
        } else {
            showToast('error', '❌ Error', data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', '❌ Error', 'Error adding coach');
    });
    
    // Close modal and reset form
    const modal = bootstrap.Modal.getInstance(document.getElementById('addCoachModal'));
    modal.hide();
    this.reset();
    document.getElementById('coachSearchResult').innerHTML = '';
});

// Load coaches list in edit modal
function loadEditCoachesList() {
    fetch('/api/athletes/list?user_role=coach')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('edit_unique_id');
                select.innerHTML = '<option value="">Select Coach</option>';
                data.athletes.forEach(athlete => {
                    const option = document.createElement('option');
                    option.value = athlete.unique_id;
                    option.textContent = `${athlete.unique_id} - ${athlete.name}`;
                    option.dataset.name = athlete.name;
                    option.dataset.gender = athlete.gender;
                    option.dataset.mobile = athlete.mobile;
                    option.dataset.stateId = athlete.state_id;
                    select.appendChild(option);
                });
            }
        });
}

// Auto-populate name in edit modal
document.getElementById('edit_unique_id').addEventListener('change', function() {
    const select = this;
    const selectedOption = select.options[select.selectedIndex];
    const name = selectedOption.dataset.name || '';
    const gender = selectedOption.dataset.gender || '';
    const mobile = selectedOption.dataset.mobile || '';
    const stateId = selectedOption.dataset.stateId || '';
    
    document.getElementById('edit_name').value = name;
    if (gender) document.getElementById('edit_gender').value = gender;
    if (mobile) document.getElementById('edit_mobile').value = mobile;
    if (stateId) document.getElementById('edit_state').value = stateId;
    document.getElementById('editCoachSearchResult').innerHTML = '';
});

// Search in edit modal
document.getElementById('edit_search_unique_id').addEventListener('input', function() {
    const uniqueId = this.value.trim();
    const resultDiv = document.getElementById('editCoachSearchResult');
    
    if (!uniqueId || uniqueId.length < 3) {
        resultDiv.innerHTML = '';
        return;
    }
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=coach`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                document.getElementById('edit_unique_id').value = data.athlete.unique_id;
                document.getElementById('edit_name').value = data.athlete.name;
                if (data.athlete.gender) document.getElementById('edit_gender').value = data.athlete.gender;
                if (data.athlete.mobile) document.getElementById('edit_mobile').value = data.athlete.mobile;
                if (data.athlete.state_id) document.getElementById('edit_state').value = data.athlete.state_id;
                resultDiv.innerHTML = `<div class="alert alert-success alert-sm"><i class="fas fa-check"></i> Found: ${data.athlete.name}</div>`;
            } else {
                resultDiv.innerHTML = '<div class="alert alert-danger alert-sm"><i class="fas fa-times"></i> Not found</div>';
            }
        });
});

// Edit coach function
function editCoach(id) {
    loadEditCoachesList();
    
    fetch(`/academy/coaches/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const coach = data.coach;
                document.getElementById('edit_coach_id').value = coach.id;
                
                setTimeout(() => {
                    document.getElementById('edit_unique_id').value = coach.unique_id;
                    document.getElementById('edit_name').value = coach.name;
                }, 300);
                
                document.getElementById('edit_gender').value = coach.gender;
                document.getElementById('edit_mobile').value = coach.mobile;
                document.getElementById('edit_state').value = coach.state_id;
                document.getElementById('edit_doj').value = coach.doj ? coach.doj.split('T')[0] : '';
                document.getElementById('edit_period_upto').value = coach.period_upto ? coach.period_upto.split('T')[0] : '';
                document.getElementById('edit_academy_type').value = coach.academy_type;
                document.getElementById('edit_location_category').value = coach.location_category;
                document.getElementById('edit_status').value = coach.status;
                
                const disciplineSelect = document.getElementById('edit_discipline');
                Array.from(disciplineSelect.options).forEach(option => {
                    option.selected = coach.discipline.includes(option.value);
                });
                
                new bootstrap.Modal(document.getElementById('editCoachModal')).show();
            }
        });
}

// Update coach form submission
document.getElementById('editCoachForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('edit_coach_id').value;
    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    fetch(`/academy/coaches/${id}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', '✅ Success', data.message); setTimeout(() => location.reload(), 1000);
            
        } else {
            showToast('error', '❌ Error', data.message);
        }
    });
    
    bootstrap.Modal.getInstance(document.getElementById('editCoachModal')).hide();
});

// Delete coach function
function deleteCoach(id) {
    if (confirm('Are you sure you want to delete this coach?')) {
        fetch(`/academy/coaches/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('success', '✅ Success', data.message); setTimeout(() => location.reload(), 1000);
                
            } else {
                showToast('error', '❌ Error', data.message);
            }
        });
    }
}

// Transfer coach function
function transferCoach(id) {
    fetch(`/academy/coaches/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const coachName = data.coach.name;
                const toAcademyId = prompt(`Transfer ${coachName} to Academy ID:`);
                
                if (toAcademyId) {
                    fetch(`/academy/coaches/${id}/transfer`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ to_academy_id: toAcademyId })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast('success', '✅ Success', data.message); setTimeout(() => location.reload(), 1000);
                            
                        } else {
                            showToast('error', '❌ Error', data.message);
                        }
                    });
                }
            }
        });
}

// View coach details by unique_id
function viewCoachDetails(uniqueId) {
    const modal = new bootstrap.Modal(document.getElementById('viewCoachModal'));
    modal.show();
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=coach`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                const coach = data.athlete;
                document.getElementById('coachDetailsContent').innerHTML = generateProfileHTML(coach, 'Coach');
            } else {
                document.getElementById('coachDetailsContent').innerHTML = '<div class="p-4"><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Coach not found</div></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('coachDetailsContent').innerHTML = '<div class="p-4"><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Error loading coach details</div></div>';
        });
}

// Generate profile HTML (reusable function)
function generateProfileHTML(person, role) {
    // Format address
    let addressText = 'Not provided';
    if (person.address) {
        if (typeof person.address === 'object') {
            const addr = person.address;
            addressText = [addr.house, addr.street, addr.landmark, addr.district, addr.state, addr.pincode]
                .filter(Boolean).join(', ') || 'Not provided';
        } else {
            addressText = person.address;
        }
    }
    
    // Format sports
    let sportsHtml = '<span class="text-muted">Not provided</span>';
    if (person.sports) {
        let sportsList = [];
        if (Array.isArray(person.sports)) {
            sportsList = person.sports;
        } else if (typeof person.sports === 'object') {
            sportsList = Object.values(person.sports);
        } else if (typeof person.sports === 'string') {
            sportsList = [person.sports];
        }
        if (sportsList.length > 0) {
            sportsHtml = sportsList.map(sport => `<span class="badge bg-primary me-1 mb-1">${sport}</span>`).join('');
        }
    }
    
    const aadhaarData = person.aadhaar_data || {};
    const aadhaarAddress = aadhaarData.address || '';
    
    return `
        <div class="p-4" style="background: #f8fafc;">
            <div class="card mb-4" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            ${person.photo ? 
                                `<img src="${person.photo}" alt="${person.name}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">` :
                                person.aadhaar_photo ?
                                `<img src="${person.aadhaar_photo}" alt="${person.name}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">` :
                                `<div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #2653c3 0%, #1e40af 100%); color: white; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 600; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">${person.name ? person.name.charAt(0).toUpperCase() : role.charAt(0)}</div>`
                            }
                            <h4 class="fw-bold mb-1 mt-3" style="color: #1e293b;">${person.name || 'N/A'}</h4>
                            <p class="text-muted mb-0" style="font-size: 13px;">${person.unique_id || 'N/A'}</p>
                        </div>
                        <div class="col-md-9">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="text-center p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                        <i class="fas fa-shield-${person.aadhaar_status === 'verified' ? 'check text-success' : 'alt text-warning'}" style="font-size: 1.5rem;"></i>
                                        <div class="fw-bold mt-2" style="color: #1e293b; font-size: 14px;">${person.aadhaar_status ? person.aadhaar_status.charAt(0).toUpperCase() + person.aadhaar_status.slice(1) : 'Pending'}</div>
                                        <small class="text-muted" style="font-size: 12px;">KYC Status</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                        <i class="fas fa-${person.is_approved ? 'check-circle text-success' : 'clock text-warning'}" style="font-size: 1.5rem;"></i>
                                        <div class="fw-bold mt-2" style="color: #1e293b; font-size: 14px;">${person.is_approved ? 'Approved' : 'Pending'}</div>
                                        <small class="text-muted" style="font-size: 12px;">Account Status</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                        <i class="fas fa-map-marker-alt text-primary" style="font-size: 1.5rem;"></i>
                                        <div class="fw-bold mt-2" style="color: #1e293b; font-size: 14px;">${person.state_name || 'N/A'}</div>
                                        <small class="text-muted" style="font-size: 12px;">State</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div class="card-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; border-radius: 12px 12px 0 0;">
                    <h5 class="mb-0" style="color: #1e293b; font-size: 16px; font-weight: 600;">
                        <i class="fas fa-user-edit me-2"></i>Profile Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-user me-2"></i>Personal Information
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Full Name</label>
                            <div class="fw-bold" style="color: #1e293b; font-size: 14px;">${person.name || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Registration ID</label>
                            <div class="fw-bold" style="color: #1e293b; font-size: 14px;">${person.unique_id || 'Not provided'}</div>
                        </div>
                        ${person.father_name ? `
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Father's Name</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.father_name}</div>
                        </div>
                        ` : ''}
                        ${person.dob ? `
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Date of Birth</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.dob}</div>
                        </div>
                        ` : ''}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Gender</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.gender ? person.gender.charAt(0).toUpperCase() + person.gender.slice(1) : 'Not provided'}</div>
                        </div>
                        ${person.blood_group ? `
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Blood Group</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.blood_group}</div>
                        </div>
                        ` : ''}
                        
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-phone me-2"></i>Contact Information
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Email Address</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.email || 'Not provided'}</div>
                            ${person.email_verified_at ? `<small class="text-success"><i class="fas fa-check-circle me-1"></i>Verified</small>` : ''}
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Phone Number</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.phone || person.mobile || 'Not provided'}</div>
                            ${person.phone_verified_at ? `<small class="text-success"><i class="fas fa-check-circle me-1"></i>Verified</small>` : ''}
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Address</label>
                            <div style="color: #1e293b; font-size: 14px;">${addressText}</div>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-running me-2"></i>Sports Information
                            </h6>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Sports</label>
                            <div>${sportsHtml}</div>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-info-circle me-2"></i>Account Status
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Status</label>
                            <div><span class="badge bg-${person.status === 'active' ? 'success' : 'warning'}" style="font-size: 12px;">${person.status ? person.status.charAt(0).toUpperCase() + person.status.slice(1) : 'N/A'}</span></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Approval Status</label>
                            <div><span class="badge bg-${person.is_approved ? 'success' : 'secondary'}" style="font-size: 12px;">${person.is_approved ? 'Approved' : 'Pending'}</span></div>
                        </div>
                        
                        ${person.academy_coach ? `
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-school me-2"></i>Academy Information
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Name</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.academy_name || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy ID</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.academy_unique_id || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy State</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.academy_state || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Discipline</label>
                            <div>${person.academy_coach.discipline && Array.isArray(person.academy_coach.discipline) ? person.academy_coach.discipline.map(d => `<span class="badge bg-primary me-1 mb-1">${d}</span>`).join('') : 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Date of Joining</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.doj || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Period Upto</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.period_upto || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Type</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.academy_type ? person.academy_coach.academy_type.charAt(0).toUpperCase() + person.academy_coach.academy_type.slice(1).replace('-', ' ') : 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Location Category</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.location_category ? person.academy_coach.location_category.charAt(0).toUpperCase() + person.academy_coach.location_category.slice(1) : 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Status</label>
                            <div><span class="badge bg-${person.academy_coach.status === 'active' ? 'success' : 'warning'}" style="font-size: 12px;">${person.academy_coach.status ? person.academy_coach.status.charAt(0).toUpperCase() + person.academy_coach.status.slice(1) : 'N/A'}</span></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">State</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_coach.state_name || 'Not provided'}</div>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;
}
</script>
@endpush