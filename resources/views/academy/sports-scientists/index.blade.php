@extends('academy.layouts.app')

@section('title', 'Sports Scientists')
@section('page-title', 'Sports Scientists')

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
        min-width: 1300px;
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
                        <h5 class="mb-0"><i class="fas fa-microscope me-2"></i>Sports Scientists</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addScientistModal">
                            <i class="fas fa-plus me-2"></i>Add Sports Scientist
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
                                <th>Category</th>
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
                            @forelse($academyScientists as $scientist)
                                <tr>
                                    <td><a href="javascript:void(0)" onclick="viewScientistDetails('{{ $scientist->unique_id }}')" class="text-primary fw-semibold" style="cursor: pointer;">{{ $scientist->unique_id }}</a></td>
                                    <td>{{ $scientist->name }}</td>
                                    <td>
                                        @if($scientist->discipline && is_array($scientist->discipline))
                                            @foreach($scientist->discipline as $disc)
                                                <span class="badge bg-secondary me-1">{{ $academy->sports_list_names[$disc] ?? $disc }}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td><span class="badge bg-info">{{ $scientist->category ?? 'N/A' }}</span></td>
                                    <td>{{ ucfirst($scientist->gender) }}</td>
                                    <td>{{ $scientist->mobile }}</td>
                                    <td>{{ $scientist->state->name ?? 'N/A' }}</td>
                                    <td>{{ $scientist->doj->format('d/m/Y') }}</td>
                                    <td>{{ $scientist->period_upto->format('d/m/Y') }}</td>
                                    <td>{{ ucfirst(str_replace('-', ' ', $scientist->academy_type)) }}</td>
                                    <td>{{ ucfirst($scientist->location_category) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $scientist->status === 'active' ? 'success' : 'warning' }}">
                                            {{ ucfirst(str_replace('-', ' ', $scientist->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($scientist->transferred_from_academy_id)
                                            <span class="badge bg-info">{{ $scientist->transferredFromAcademy->unique_id ?? 'N/A' }}</span>
                                        @endif
                                        <a href="{{ route('academy.sports-scientists.view', $scientist->id) }}" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editScientist({{ $scientist->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="transferScientist({{ $scientist->id }})" title="Transfer">
                                            <i class="fas fa-exchange-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteScientist({{ $scientist->id }})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No sports scientists registered yet.</p>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addScientistModal">
                                            <i class="fas fa-plus me-2"></i>Add First Sports Scientist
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

<!-- Add Sports Scientist Modal -->
<div class="modal fade" id="addScientistModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Sports Scientist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addScientistForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unique_id" class="form-label">Scientist Unique ID</label>
                            <select class="form-select" id="unique_id" name="unique_id" required>
                                <option value="">Select Scientist</option>
                            </select>
                            <div class="mt-2">
                                <input type="text" class="form-control" id="search_unique_id" placeholder="Or search by unique ID">
                            </div>
                            <div id="scientistSearchResult" class="mt-2"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="scientist_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="scientist_name" name="name" readonly>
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
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Anthropometry">Anthropometry</option>
                                <option value="Biochemical">Biochemical</option>
                                <option value="Biomechanics">Biomechanics</option>
                                <option value="Nutrition">Nutrition</option>
                                <option value="Physiology">Physiology</option>
                                <option value="Psychology">Psychology</option>
                                <option value="Strength and Conditioning">Strength and Conditioning</option>
                                <option value="Physiotherapy">Physiotherapy</option>
                                <option value="Masseur/Masseuse">Masseur/Masseuse</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="tel" class="form-control" id="mobile" name="mobile" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="state" class="form-label">State</label>
                            <select class="form-select" id="state" name="state" required>
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="doj" class="form-label">Date of Joining</label>
                            <input type="date" class="form-control" id="doj" name="doj" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="period_upto" class="form-label">Period Upto</label>
                            <input type="date" class="form-control" id="period_upto" name="period_upto" required>
                        </div>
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
                <button type="submit" form="addScientistForm" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Sports Scientist
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $academyScientists->appends(request()->query())->links() }}
</div>


<!-- View Scientist Details Modal -->
<div class="modal fade" id="viewScientistModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2653c3 0%, #1e40af 100%); color: white;">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Sports Scientist Profile Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body p-0" id="scientistDetailsContent" style="max-height: 80vh; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Edit Sports Scientist Modal -->
<div class="modal fade" id="editScientistModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Sports Scientist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editScientistForm">
                    <input type="hidden" id="edit_scientist_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unique ID</label>
                            <select class="form-select" id="edit_unique_id" name="unique_id" required>
                                <option value="">Select Scientist</option>
                            </select>
                            <div class="mt-2">
                                <input type="text" class="form-control" id="edit_search_unique_id" placeholder="Or search by unique ID">
                            </div>
                            <div id="editScientistSearchResult" class="mt-2"></div>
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
                            <label class="form-label">Category</label>
                            <select class="form-select" id="edit_category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Anthropometry">Anthropometry</option>
                                <option value="Biochemical">Biochemical</option>
                                <option value="Biomechanics">Biomechanics</option>
                                <option value="Nutrition">Nutrition</option>
                                <option value="Physiology">Physiology</option>
                                <option value="Psychology">Psychology</option>
                                <option value="Strength and Conditioning">Strength and Conditioning</option>
                                <option value="Physiotherapy">Physiotherapy</option>
                                <option value="Masseur/Masseuse">Masseur/Masseuse</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" id="edit_gender" name="gender" required>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="tel" class="form-control" id="edit_mobile" name="mobile" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <select class="form-select" id="edit_state" name="state" required>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">DOJ</label>
                            <input type="date" class="form-control" id="edit_doj" name="doj" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Period Upto</label>
                            <input type="date" class="form-control" id="edit_period_upto" name="period_upto" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Academy Type</label>
                            <select class="form-select" id="edit_academy_type" name="academy_type" required>
                                <option value="residential">Residential</option>
                                <option value="non-residential">Non Residential</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location Category</label>
                            <select class="form-select" id="edit_location_category" name="location_category" required>
                                <option value="urban">Urban</option>
                                <option value="rural">Rural</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="edit_status" name="status" required>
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
                <button type="submit" form="editScientistForm" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Load scientists list on page load
document.addEventListener('DOMContentLoaded', function() {
    loadScientistsList();
});

function loadScientistsList() {
    fetch('/api/athletes/list?user_role=scientist')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('unique_id');
                select.innerHTML = '<option value="">Select Scientist</option>';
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

// Auto-populate name when scientist is selected from dropdown
document.getElementById('unique_id').addEventListener('change', function() {
    const select = this;
    const selectedOption = select.options[select.selectedIndex];
    const name = selectedOption.dataset.name || '';
    const gender = selectedOption.dataset.gender || '';
    const mobile = selectedOption.dataset.mobile || '';
    const stateId = selectedOption.dataset.stateId || '';
    
    document.getElementById('scientist_name').value = name;
    if (gender) document.getElementById('gender').value = gender;
    if (mobile) document.getElementById('mobile').value = mobile;
    if (stateId) document.getElementById('state').value = stateId;
    document.getElementById('scientistSearchResult').innerHTML = '';
});

// Search scientist by unique ID (manual search)
document.getElementById('search_unique_id').addEventListener('input', function() {
    const uniqueId = this.value.trim();
    const resultDiv = document.getElementById('scientistSearchResult');
    
    if (!uniqueId) {
        resultDiv.innerHTML = '';
        return;
    }
    
    if (uniqueId.length < 3) {
        return;
    }
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=scientist`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                document.getElementById('unique_id').value = data.athlete.unique_id;
                document.getElementById('scientist_name').value = data.athlete.name;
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
document.getElementById('addScientistForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("academy.sports-scientists.store") }}', {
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
            location.reload(); // Reload to show new scientist
        } else {
            showToast('error', '❌ Error', data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', '❌ Error', 'Error adding scientist');
    });
    
    // Close modal and reset form
    const modal = bootstrap.Modal.getInstance(document.getElementById('addScientistModal'));
    modal.hide();
    this.reset();
    document.getElementById('scientistSearchResult').innerHTML = '';
});

// Load scientists list in edit modal
function loadEditScientistsList() {
    fetch('/api/athletes/list?user_role=scientist')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('edit_unique_id');
                select.innerHTML = '<option value="">Select Scientist</option>';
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
    document.getElementById('editScientistSearchResult').innerHTML = '';
});

// Search in edit modal
document.getElementById('edit_search_unique_id').addEventListener('input', function() {
    const uniqueId = this.value.trim();
    const resultDiv = document.getElementById('editScientistSearchResult');
    
    if (!uniqueId || uniqueId.length < 3) {
        resultDiv.innerHTML = '';
        return;
    }
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=scientist`)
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

// Edit scientist function
function editScientist(id) {
    loadEditScientistsList();
    
    fetch(`/academy/sports-scientists/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const scientist = data.scientist;
                document.getElementById('edit_scientist_id').value = scientist.id;
                
                setTimeout(() => {
                    document.getElementById('edit_unique_id').value = scientist.unique_id;
                    document.getElementById('edit_name').value = scientist.name;
                }, 300);
                
                document.getElementById('edit_category').value = scientist.category;
                document.getElementById('edit_gender').value = scientist.gender;
                document.getElementById('edit_mobile').value = scientist.mobile;
                document.getElementById('edit_state').value = scientist.state_id;
                document.getElementById('edit_doj').value = scientist.doj ? scientist.doj.split('T')[0] : '';
                document.getElementById('edit_period_upto').value = scientist.period_upto ? scientist.period_upto.split('T')[0] : '';
                document.getElementById('edit_academy_type').value = scientist.academy_type;
                document.getElementById('edit_location_category').value = scientist.location_category;
                document.getElementById('edit_status').value = scientist.status;
                
                const disciplineSelect = document.getElementById('edit_discipline');
                Array.from(disciplineSelect.options).forEach(option => {
                    option.selected = scientist.discipline.includes(option.value);
                });
                
                new bootstrap.Modal(document.getElementById('editScientistModal')).show();
            }
        });
}

// Update scientist form submission
document.getElementById('editScientistForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('edit_scientist_id').value;
    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    fetch(`/academy/sports-scientists/${id}`, {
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
    
    bootstrap.Modal.getInstance(document.getElementById('editScientistModal')).hide();
});

// Delete scientist function
function deleteScientist(id) {
    if (confirm('Are you sure you want to delete this scientist?')) {
        fetch(`/academy/sports-scientists/${id}`, {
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

// Transfer scientist function
function transferScientist(id) {
    fetch(`/academy/sports-scientists/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const scientistName = data.scientist.name;
                const toAcademyId = prompt(`Transfer ${scientistName} to Academy ID:`);
                
                if (toAcademyId) {
                    fetch(`/academy/sports-scientists/${id}/transfer`, {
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

// View scientist details by unique_id
function viewScientistDetails(uniqueId) {
    const modal = new bootstrap.Modal(document.getElementById('viewScientistModal'));
    modal.show();
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=scientist`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                const scientist = data.athlete;
                document.getElementById('scientistDetailsContent').innerHTML = generateProfileHTML(scientist, 'Sports Scientist');
            } else {
                document.getElementById('scientistDetailsContent').innerHTML = '<div class="p-4"><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Sports Scientist not found</div></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('scientistDetailsContent').innerHTML = '<div class="p-4"><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Error loading scientist details</div></div>';
        });
}

// Generate profile HTML (reusable function)
function generateProfileHTML(person, role) {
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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Gender</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.gender ? person.gender.charAt(0).toUpperCase() + person.gender.slice(1) : 'Not provided'}</div>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-phone me-2"></i>Contact Information
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Email Address</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.email || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Phone Number</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.phone || person.mobile || 'Not provided'}</div>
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
                        
                        ${person.academy_scientist ? `
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                <i class="fas fa-school me-2"></i>Academy Information
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Name</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.academy_name || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy ID</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.academy_unique_id || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy State</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.academy_state || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Category</label>
                            <div><span class="badge bg-info" style="font-size: 12px;">${person.academy_scientist.category || 'Not provided'}</span></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Discipline</label>
                            <div>${person.academy_scientist.discipline && Array.isArray(person.academy_scientist.discipline) ? person.academy_scientist.discipline.map(d => `<span class="badge bg-primary me-1 mb-1">${d}</span>`).join('') : 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Date of Joining</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.doj || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Period Upto</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.period_upto || 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Type</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.academy_type ? person.academy_scientist.academy_type.charAt(0).toUpperCase() + person.academy_scientist.academy_type.slice(1).replace('-', ' ') : 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Location Category</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.location_category ? person.academy_scientist.location_category.charAt(0).toUpperCase() + person.academy_scientist.location_category.slice(1) : 'Not provided'}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Status</label>
                            <div><span class="badge bg-${person.academy_scientist.status === 'active' ? 'success' : 'warning'}" style="font-size: 12px;">${person.academy_scientist.status ? person.academy_scientist.status.charAt(0).toUpperCase() + person.academy_scientist.status.slice(1) : 'N/A'}</span></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">State</label>
                            <div style="color: #1e293b; font-size: 14px;">${person.academy_scientist.state_name || 'Not provided'}</div>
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