@extends('academy.layouts.app')

@section('title', 'Athletes')
@section('page-title', 'Athletes')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
/* Governmental Form Styling */
.gov-form {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.gov-form .form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #2653c3;
}

.gov-form .section-title {
    color: #2653c3;
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.gov-form .form-label {
    color: #495057;
    font-size: 14px;
    margin-bottom: 6px;
}

.gov-form .form-label.fw-semibold {
    font-weight: 600;
}

.gov-form .form-control,
.gov-form .form-select {
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;
    padding: 8px 12px;
}

.gov-form .form-control:focus,
.gov-form .form-select:focus {
    border-color: #2653c3;
    box-shadow: 0 0 0 0.2rem rgba(38, 83, 195, 0.15);
}

.gov-form .form-check-label {
    font-size: 14px;
    color: #495057;
}

.gov-form .text-danger {
    font-weight: bold;
}

.modal-header {
    background: linear-gradient(135deg, #2653c3 0%, #1e40af 100%);
    color: white;
}

.modal-header .modal-title {
    font-weight: 600;
    font-size: 18px;
}

.modal-header .btn-close {
    filter: brightness(0) invert(1);
}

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
                        <h5 class="mb-0"><i class="fas fa-running me-2"></i>Athletes</h5>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAthleteModal">
                            <i class="fas fa-plus me-2"></i>Add Athlete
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
                            @forelse($academyAthletes as $athlete)
                                <tr>
                                    <td><a href="javascript:void(0)" onclick="viewAthleteDetails('{{ $athlete->unique_id }}')" class="text-primary fw-semibold" style="cursor: pointer;">{{ $athlete->unique_id }}</a></td>
                                    <td>{{ $athlete->name }}</td>
                                    <td>
                                        @if($athlete->discipline && is_array($athlete->discipline))
                                            @foreach($athlete->discipline as $disc)
                                                <span class="badge bg-secondary me-1">{{ $academy->sports_list_names[$disc] ?? $disc }}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>{{ ucfirst($athlete->gender) }}</td>
                                    <td>{{ $athlete->mobile }}</td>
                                    <td>{{ $athlete->state->name ?? 'N/A' }}</td>
                                    <td>{{ $athlete->doj->format('d/m/Y') }}</td>
                                    <td>{{ $athlete->period_upto->format('d/m/Y') }}</td>
                                    <td>{{ ucfirst(str_replace('-', ' ', $athlete->academy_type)) }}</td>
                                    <td>{{ ucfirst($athlete->location_category) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $athlete->status === 'active' ? 'success' : 'warning' }}">
                                            {{ ucfirst(str_replace('-', ' ', $athlete->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($athlete->transferred_from_academy_id)
                                            <span class="badge bg-info">{{ $athlete->transferredFromAcademy->unique_id ?? 'N/A' }}</span>
                                        @endif
                                        <a href="{{ route('academy.athletes.view', $athlete->id) }}" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editAthlete({{ $athlete->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning" onclick="transferAthlete({{ $athlete->id }})" title="Transfer">
                                            <i class="fas fa-exchange-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteAthlete({{ $athlete->id }})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No athletes registered yet.</p>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAthleteModal">
                                            <i class="fas fa-plus me-2"></i>Add First Athlete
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

<!-- Add Athlete Modal -->
<div class="modal fade" id="addAthleteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add New Athlete Academy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addAthleteForm" class="gov-form">
                    @csrf
                    <!-- Source Section -->
                    <div class="form-section">
                        <h6 class="section-title">Athlete Source</h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Source <span class="text-danger">*</span></label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="source" id="source_mashal" value="mashal">
                                        <label class="form-check-label" for="source_mashal">Coming from Mashal</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="source" id="source_open_trial" value="open_trial" checked>
                                        <label class="form-check-label" for="source_open_trial">Open Trial</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3" id="mashal_id_field" style="display: none;">
                                <label for="mashal_id" class="form-label fw-semibold">Mashal ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mashal_id" name="mashal_id" placeholder="Enter Mashal ID">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Athlete Details Section -->
                    <div class="form-section">
                        <h6 class="section-title">Athlete Details</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="unique_id" class="form-label fw-semibold">Athlete Unique ID <span class="text-danger">*</span></label>
                                <select class="form-select" id="unique_id" name="unique_id" required>
                                    <option value="">Select Athlete</option>
                                </select>
                                <div class="mt-2">
                                    <input type="text" class="form-control" id="search_unique_id" placeholder="Or search by unique ID">
                                </div>
                                <div id="athleteSearchResult" class="mt-2"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="athlete_name" class="form-label fw-semibold">Name</label>
                                <input type="text" class="form-control" id="athlete_name" name="name" readonly>
                            </div>
                        </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="discipline" class="form-label fw-semibold">Discipline <span class="text-danger">*</span></label>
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
                         <div class="col-md-4 mb-3">
                            <label for="academy_type" class="form-label">Academy Type</label>
                            <select class="form-select" id="academy_type" name="academy_type" required>
                                <option value="">Select Type</option>
                                <option value="residential">Residential</option>
                                <option value="non-residential">Non Residential</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="location_category" class="form-label">Location Category</label>
                            <select class="form-select" id="location_category" name="location_category" required>
                                <option value="">Select Location</option>
                                <option value="urban">Urban</option>
                                <option value="rural">Rural</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addAthleteForm" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Athlete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $academyAthletes->appends(request()->query())->links() }}
</div>

<!-- Edit Athlete Modal -->
<div class="modal fade" id="editAthleteModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Athlete Academy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editAthleteForm" class="gov-form">
                    <input type="hidden" id="edit_athlete_id">
                    
                    <!-- Source Section -->
                    <div class="form-section">
                        <h6 class="section-title">Athlete Source</h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Source <span class="text-danger">*</span></label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="source" id="edit_source_mashal" value="mashal">
                                        <label class="form-check-label" for="edit_source_mashal">Coming from Mashal</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="source" id="edit_source_open_trial" value="open_trial" checked>
                                        <label class="form-check-label" for="edit_source_open_trial">Open Trial</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3" id="edit_mashal_id_field" style="display: none;">
                                <label for="edit_mashal_id" class="form-label fw-semibold">Mashal ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_mashal_id" name="mashal_id" placeholder="Enter Mashal ID">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Athlete Details Section -->
                    <div class="form-section">
                        <h6 class="section-title">Athlete Details</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Unique ID <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_unique_id" name="unique_id" required>
                                    <option value="">Select Athlete</option>
                                </select>
                                <div class="mt-2">
                                    <input type="text" class="form-control" id="edit_search_unique_id" placeholder="Or search by unique ID">
                                </div>
                                <div id="editAthleteSearchResult" class="mt-2"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Name</label>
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
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Academy Type</label>
                            <select class="form-select" id="edit_academy_type" name="academy_type" required>
                                <option value="residential">Residential</option>
                                <option value="non-residential">Non Residential</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Location Category</label>
                            <select class="form-select" id="edit_location_category" name="location_category" required>
                                <option value="urban">Urban</option>
                                <option value="rural">Rural</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                         <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    </div>
                   
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editAthleteForm" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Update
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Athlete Details Modal -->
<div class="modal fade" id="viewAthleteModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2653c3 0%, #1e40af 100%); color: white;">
                <h5 class="modal-title"><i class="fas fa-user-circle me-2"></i>Athlete Profile Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body p-0" id="athleteDetailsContent" style="max-height: 80vh; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Athlete Modal -->
<div class="modal fade" id="transferAthleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i>Transfer Athlete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="transferAthleteForm">
                    <input type="hidden" id="transfer_athlete_id">
                    <div class="mb-3">
                        <label class="form-label">Athlete Name</label>
                        <input type="text" class="form-control" id="transfer_athlete_name" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Transfer to Academy</label>
                        <select class="form-select" id="transfer_to_academy" required>
                            <option value="">Select Academy</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="transferAthleteForm" class="btn btn-warning">
                    <i class="fas fa-exchange-alt me-2"></i>Transfer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Load athletes list on page load
document.addEventListener('DOMContentLoaded', function() {
    loadAthletesList();
});

function loadAthletesList() {
    fetch('/api/athletes/list?user_role=athlete')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('unique_id');
                select.innerHTML = '<option value="">Select Athlete</option>';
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

// Auto-populate name, gender, mobile, state when athlete is selected from dropdown
document.getElementById('unique_id').addEventListener('change', function() {
    const select = this;
    const selectedOption = select.options[select.selectedIndex];
    const name = selectedOption.dataset.name || '';
    const gender = selectedOption.dataset.gender || '';
    const mobile = selectedOption.dataset.mobile || '';
    const stateId = selectedOption.dataset.stateId || '';
    
    document.getElementById('athlete_name').value = name;
    if (gender) document.getElementById('gender').value = gender;
    if (mobile) document.getElementById('mobile').value = mobile;
    if (stateId) document.getElementById('state').value = stateId;
    document.getElementById('athleteSearchResult').innerHTML = '';
});

// Search athlete by unique ID (manual search)
document.getElementById('search_unique_id').addEventListener('input', function() {
    const uniqueId = this.value.trim();
    const resultDiv = document.getElementById('athleteSearchResult');
    
    if (!uniqueId) {
        resultDiv.innerHTML = '';
        return;
    }
    
    if (uniqueId.length < 3) {
        return;
    }
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=athlete`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                document.getElementById('unique_id').value = data.athlete.unique_id;
                document.getElementById('athlete_name').value = data.athlete.name;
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
document.getElementById('addAthleteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("academy.athletes.store") }}', {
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
            location.reload(); // Reload to show new athlete
        } else {
            showToast('error', '❌ Error', data.message || 'Something went wrong');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', '❌ Error', 'Error adding athlete');
    });
    
    // Close modal and reset form
    const modal = bootstrap.Modal.getInstance(document.getElementById('addAthleteModal'));
    modal.hide();
    this.reset();
    document.getElementById('athleteSearchResult').innerHTML = '';
});

// Load athletes list in edit modal
function loadEditAthletesList() {
    fetch('/api/athletes/list?user_role=athlete')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('edit_unique_id');
                select.innerHTML = '<option value="">Select Athlete</option>';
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

// Auto-populate name, gender, mobile, state in edit modal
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
    document.getElementById('editAthleteSearchResult').innerHTML = '';
});

// Search in edit modal
document.getElementById('edit_search_unique_id').addEventListener('input', function() {
    const uniqueId = this.value.trim();
    const resultDiv = document.getElementById('editAthleteSearchResult');
    
    if (!uniqueId || uniqueId.length < 3) {
        resultDiv.innerHTML = '';
        return;
    }
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=athlete`)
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

// Edit athlete function
function editAthlete(id) {
    loadEditAthletesList();
    
    fetch(`/academy/athletes/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const athlete = data.athlete;
                document.getElementById('edit_athlete_id').value = athlete.id;
                
                setTimeout(() => {
                    document.getElementById('edit_unique_id').value = athlete.unique_id;
                    document.getElementById('edit_name').value = athlete.name;
                }, 300);
                
                document.getElementById('edit_gender').value = athlete.gender;
                document.getElementById('edit_mobile').value = athlete.mobile;
                document.getElementById('edit_state').value = athlete.state_id;
                document.getElementById('edit_doj').value = athlete.doj ? athlete.doj.split('T')[0] : '';
                document.getElementById('edit_period_upto').value = athlete.period_upto ? athlete.period_upto.split('T')[0] : '';
                document.getElementById('edit_academy_type').value = athlete.academy_type;
                document.getElementById('edit_location_category').value = athlete.location_category;
                document.getElementById('edit_status').value = athlete.status;
                
                // Set source radio buttons
                const editSourceMashal = document.getElementById('edit_source_mashal');
                const editSourceOpenTrial = document.getElementById('edit_source_open_trial');
                const editMashalIdField = document.getElementById('edit_mashal_id_field');
                const editMashalIdInput = document.getElementById('edit_mashal_id');
                
                if (editSourceMashal && editSourceOpenTrial && editMashalIdField && editMashalIdInput) {
                    if (athlete.source === 'mashal') {
                        editSourceMashal.checked = true;
                        editMashalIdField.style.display = 'block';
                        editMashalIdInput.value = athlete.mashal_id || '';
                        editMashalIdInput.required = true;
                    } else {
                        editSourceOpenTrial.checked = true;
                        editMashalIdField.style.display = 'none';
                        editMashalIdInput.required = false;
                    }
                }
                
                const disciplineSelect = document.getElementById('edit_discipline');
                Array.from(disciplineSelect.options).forEach(option => {
                    option.selected = athlete.discipline.includes(option.value);
                });
                
                new bootstrap.Modal(document.getElementById('editAthleteModal')).show();
            }
        })
        .catch(error => {
            console.error('Error loading athlete:', error);
            showToast('error', '❌ Error', 'Failed to load athlete data');
        });
}

// Update athlete form submission
document.getElementById('editAthleteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('edit_athlete_id').value;
    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    fetch(`/academy/athletes/${id}`, {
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
    
    bootstrap.Modal.getInstance(document.getElementById('editAthleteModal')).hide();
});

// Delete athlete function
function deleteAthlete(id) {
    if (confirm('Are you sure you want to delete this athlete?')) {
        fetch(`/academy/athletes/${id}`, {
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

// Transfer athlete function
function transferAthlete(id) {
    fetch(`/academy/athletes/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('transfer_athlete_id').value = data.athlete.id;
                document.getElementById('transfer_athlete_name').value = data.athlete.name;
                
                // Load academies list
                fetch('/api/academies/list')
                    .then(response => response.json())
                    .then(academiesData => {
                        const select = document.getElementById('transfer_to_academy');
                        select.innerHTML = '<option value="">Select Academy</option>';
                        academiesData.academies.forEach(academy => {
                            select.innerHTML += `<option value="${academy.id}">${academy.name} (${academy.unique_id})</option>`;
                        });
                    });
                
                new bootstrap.Modal(document.getElementById('transferAthleteModal')).show();
            }
        });
}

// Transfer form submission
document.getElementById('transferAthleteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('transfer_athlete_id').value;
    const toAcademyId = document.getElementById('transfer_to_academy').value;
    
    if (!toAcademyId) {
        showToast('warning', '⚠️ Warning', 'Please select an academy');
        return;
    }
    
    fetch(`/academy/athletes/${id}/transfer`, {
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
    
    bootstrap.Modal.getInstance(document.getElementById('transferAthleteModal')).hide();
});

// Toggle Mashal ID field visibility
document.querySelectorAll('input[name="source"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const mashalField = this.closest('form').querySelector('[id$="mashal_id_field"]');
        const mashalInput = this.closest('form').querySelector('[id$="mashal_id"]');
        if (this.value === 'mashal') {
            mashalField.style.display = 'block';
            mashalInput.required = true;
        } else {
            mashalField.style.display = 'none';
            mashalInput.required = false;
            mashalInput.value = '';
        }
    });
});

// View athlete details by unique_id
function viewAthleteDetails(uniqueId) {
    const modal = new bootstrap.Modal(document.getElementById('viewAthleteModal'));
    modal.show();
    
    fetch(`/api/athletes/search/${uniqueId}?user_role=athlete`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.athlete) {
                const athlete = data.athlete;
                
                // Format address
                let addressText = 'Not provided';
                if (athlete.address) {
                    if (typeof athlete.address === 'object') {
                        const addr = athlete.address;
                        addressText = [addr.house, addr.street, addr.landmark, addr.district, addr.state, addr.pincode]
                            .filter(Boolean).join(', ') || 'Not provided';
                    } else {
                        addressText = athlete.address;
                    }
                }
                
                // Format sports
                let sportsHtml = '<span class="text-muted">Not provided</span>';
                if (athlete.sports) {
                    let sportsList = [];
                    if (Array.isArray(athlete.sports)) {
                        sportsList = athlete.sports;
                    } else if (typeof athlete.sports === 'object') {
                        sportsList = Object.values(athlete.sports);
                    } else if (typeof athlete.sports === 'string') {
                        sportsList = [athlete.sports];
                    }
                    if (sportsList.length > 0) {
                        sportsHtml = sportsList.map(sport => `<span class="badge bg-primary me-1 mb-1">${sport}</span>`).join('');
                    }
                }
                
                // Format Aadhaar data
                const aadhaarData = athlete.aadhaar_data || {};
                const aadhaarAddress = aadhaarData.address || '';
                
                // Format education
                let educationHtml = '<div class="text-muted">Not provided</div>';
                if (athlete.education && Array.isArray(athlete.education) && athlete.education.length > 0) {
                    educationHtml = athlete.education.map(edu => `
                        <div class="border rounded p-2 mb-2" style="background: white;">
                            <div class="fw-semibold">${edu.degree || 'N/A'}</div>
                            <small class="text-muted">${edu.institution || 'N/A'} ${edu.year ? '(' + edu.year + ')' : ''}</small>
                        </div>
                    `).join('');
                }
                
                // Format languages
                let languagesHtml = '<div class="text-muted">Not provided</div>';
                if (athlete.languages && Array.isArray(athlete.languages) && athlete.languages.length > 0) {
                    languagesHtml = athlete.languages.map(lang => `
                        <div class="border rounded p-2 mb-2" style="background: white;">
                            <div class="fw-semibold">${lang.name || 'N/A'} <span class="badge bg-secondary">${lang.proficiency || 'N/A'}</span></div>
                            <small class="text-muted">${[lang.can_read ? 'Read' : '', lang.can_write ? 'Write' : '', lang.can_speak ? 'Speak' : ''].filter(Boolean).join(', ') || 'N/A'}</small>
                        </div>
                    `).join('');
                }
                
                // Format achievements
                let achievementsHtml = '<div class="text-muted">Not provided</div>';
                if (athlete.achievements && Array.isArray(athlete.achievements) && athlete.achievements.length > 0) {
                    achievementsHtml = athlete.achievements.map(ach => `
                        <div class="border rounded p-2 mb-2" style="background: white;">
                            <div class="fw-semibold"><i class="fas fa-trophy text-warning me-1"></i>${ach.title || 'N/A'}</div>
                            <small class="text-muted">${ach.event || ''} ${ach.position ? '- ' + ach.position : ''} ${ach.year ? '(' + ach.year + ')' : ''}</small>
                        </div>
                    `).join('');
                }
                
                // Format medical history
                let medicalHtml = '<div class="text-muted">Not provided</div>';
                if (athlete.medical_history && Array.isArray(athlete.medical_history) && athlete.medical_history.length > 0) {
                    medicalHtml = athlete.medical_history.map(med => `
                        <div class="border rounded p-2 mb-2" style="background: white;">
                            <div class="fw-semibold">${med.condition || 'N/A'} ${med.year ? '(' + med.year + ')' : ''}</div>
                            <small class="text-muted">${med.notes || ''}</small>
                        </div>
                    `).join('');
                }
                
                // Format kit details
                let kitHtml = '<div class="text-muted">Not provided</div>';
                if (athlete.kit_details && Array.isArray(athlete.kit_details) && athlete.kit_details.length > 0) {
                    kitHtml = athlete.kit_details.map(kit => `
                        <div class="border rounded p-2 mb-2" style="background: white;">
                            <div class="fw-semibold">${kit.item || 'N/A'} ${kit.size ? '- Size: ' + kit.size : ''}</div>
                            <small class="text-muted">${kit.brand || ''} ${kit.notes ? '- ' + kit.notes : ''}</small>
                        </div>
                    `).join('');
                }
                
                // Format bank info
                const bankInfo = athlete.bank_info || {};
                

                
                // Format documents
                let documentsHtml = '<div class="text-muted">Not provided</div>';
                if (athlete.documents && Array.isArray(athlete.documents) && athlete.documents.length > 0) {
                    documentsHtml = `<div class="fw-bold mb-2">${athlete.documents.length} document(s) uploaded</div>`;
                    documentsHtml += athlete.documents.map((doc, idx) => `
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            <div>
                                <div class="fw-semibold">Document ${idx + 1}</div>
                                <small class="text-muted">${typeof doc === 'string' ? doc.split('/').pop() : 'Document'}</small>
                            </div>
                        </div>
                    `).join('');
                }
                
                const content = `
                    <div class="p-4" style="background: #f8fafc;">
                        <!-- Profile Header Card -->
                        <div class="card mb-4" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-3 text-center">
                                        ${athlete.photo ? 
                                            `<img src="${athlete.photo}" alt="${athlete.name}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">` :
                                            athlete.aadhaar_photo ?
                                            `<img src="${athlete.aadhaar_photo}" alt="${athlete.name}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">` :
                                            `<div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); color: white; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 600; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">${athlete.name ? athlete.name.charAt(0).toUpperCase() : 'A'}</div>`
                                        }
                                        <h4 class="fw-bold mb-1 mt-3" style="color: #1e293b;">${athlete.name || 'N/A'}</h4>
                                        <p class="text-muted mb-0" style="font-size: 13px;">${athlete.unique_id || 'N/A'}</p>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <div class="text-center p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                                    <i class="fas fa-shield-${athlete.aadhaar_status === 'verified' ? 'check text-success' : 'alt text-warning'}" style="font-size: 1.5rem;"></i>
                                                    <div class="fw-bold mt-2" style="color: #1e293b; font-size: 14px;">${athlete.aadhaar_status ? athlete.aadhaar_status.charAt(0).toUpperCase() + athlete.aadhaar_status.slice(1) : 'Pending'}</div>
                                                    <small class="text-muted" style="font-size: 12px;">KYC Status</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="text-center p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                                    <i class="fas fa-${athlete.is_approved ? 'check-circle text-success' : 'clock text-warning'}" style="font-size: 1.5rem;"></i>
                                                    <div class="fw-bold mt-2" style="color: #1e293b; font-size: 14px;">${athlete.is_approved ? 'Approved' : 'Pending'}</div>
                                                    <small class="text-muted" style="font-size: 12px;">Account Status</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="text-center p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                                    <i class="fas fa-map-marker-alt text-primary" style="font-size: 1.5rem;"></i>
                                                    <div class="fw-bold mt-2" style="color: #1e293b; font-size: 14px;">${athlete.state_name || 'N/A'}</div>
                                                    <small class="text-muted" style="font-size: 12px;">State</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Profile Information Card -->
                        <div class="card" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <div class="card-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 16px 20px; border-radius: 12px 12px 0 0;">
                                <h5 class="mb-0" style="color: #1e293b; font-size: 16px; font-weight: 600;">
                                    <i class="fas fa-user-edit me-2"></i>Profile Information
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <!-- Personal Information -->
                                    <div class="col-12">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-user me-2"></i>Personal Information
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Full Name</label>
                                        <div class="fw-bold" style="color: #1e293b; font-size: 14px;">${athlete.name || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Registration ID</label>
                                        <div class="fw-bold" style="color: #1e293b; font-size: 14px;">${athlete.unique_id || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Father's Name</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.father_name || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Date of Birth</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.dob || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Gender</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.gender ? athlete.gender.charAt(0).toUpperCase() + athlete.gender.slice(1) : 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Blood Group</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.blood_group || 'Not provided'}</div>
                                    </div>
                                    
                                    <!-- Contact Information -->
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-phone me-2"></i>Contact Information
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Email Address</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.email || 'Not provided'}</div>
                                        ${athlete.email_verified_at ? `<small class="text-success"><i class="fas fa-check-circle me-1"></i>Verified</small>` : ''}
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Phone Number</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.phone || athlete.mobile || 'Not provided'}</div>
                                        ${athlete.phone_verified_at ? `<small class="text-success"><i class="fas fa-check-circle me-1"></i>Verified</small>` : ''}
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Address</label>
                                        <div style="color: #1e293b; font-size: 14px;">${addressText}</div>
                                    </div>
                                    
                                    <!-- Identity Information -->
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-id-card me-2"></i>Identity Information
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">State</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.state_name || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Aadhaar Number</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.aadhaar_number ? 'XXXX-XXXX-' + athlete.aadhaar_number.slice(-4) : 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Aadhaar Status</label>
                                        <div><span class="badge bg-${athlete.aadhaar_status === 'verified' ? 'success' : 'warning'}" style="font-size: 12px;">${athlete.aadhaar_status || 'Pending'}</span></div>
                                    </div>
                                    ${athlete.aadhaar_ref ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Aadhaar Reference</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.aadhaar_ref}</div>
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Sports Information -->
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-running me-2"></i>Sports Information
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Sports</label>
                                        <div>${sportsHtml}</div>
                                    </div>
                                    ${athlete.user_role ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">User Role</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.user_role.charAt(0).toUpperCase() + athlete.user_role.slice(1)}</div>
                                    </div>
                                    ` : ''}
                                    ${athlete.bio ? `
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Bio</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.bio}</div>
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Aadhaar Information (from KYC) -->
                                    ${aadhaarAddress ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-lock me-2"></i>Aadhaar Information (from KYC)
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Address from Aadhaar</label>
                                        <div style="color: #1e293b; font-size: 14px;">${aadhaarAddress}</div>
                                        <small class="text-info"><i class="fas fa-lock me-1"></i>From Aadhaar verification</small>
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Physical Measurements -->
                                    ${athlete.height || athlete.weight ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-ruler me-2"></i>Physical Measurements
                                        </h6>
                                    </div>
                                    ${athlete.height ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Height</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.height} cm</div>
                                    </div>
                                    ` : ''}
                                    ${athlete.weight ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Weight</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.weight} kg</div>
                                    </div>
                                    ` : ''}
                                    ` : ''}
                                    
                                    <!-- Academy & Coach Details -->
                                    ${athlete.academy_name || athlete.coach_name ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-school me-2"></i>Academy & Coach Details
                                        </h6>
                                    </div>
                                    ${athlete.academy_name ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_name}</div>
                                    </div>
                                    ` : ''}
                                    ${athlete.coach_name ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Coach</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.coach_name}</div>
                                    </div>
                                    ` : ''}
                                    ` : ''}
                                    
                                    <!-- Education Details -->
                                    ${athlete.education && athlete.education.length > 0 ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-graduation-cap me-2"></i>Education Details
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Education Qualifications</label>
                                        ${educationHtml}
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Languages -->
                                    ${athlete.languages && athlete.languages.length > 0 ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-language me-2"></i>Languages
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Known Languages</label>
                                        ${languagesHtml}
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Achievements -->
                                    ${athlete.achievements && athlete.achievements.length > 0 ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-trophy me-2"></i>Achievements
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Sports Achievements</label>
                                        ${achievementsHtml}
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Success Story -->
                                    ${athlete.success_story ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-star me-2"></i>Success Story
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Your Success Story</label>
                                        <div style="color: #1e293b; font-size: 14px; line-height: 1.6;">${athlete.success_story}</div>
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Medical Information -->
                                    ${athlete.medical_history && athlete.medical_history.length > 0 ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-heartbeat me-2"></i>Medical Information
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Medical History</label>
                                        ${medicalHtml}
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Kit & Equipment Details -->
                                    ${athlete.kit_details && athlete.kit_details.length > 0 ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-tshirt me-2"></i>Kit & Equipment Details
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Kit & Equipment</label>
                                        ${kitHtml}
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Bank Information -->
                                    ${bankInfo.account_holder || bankInfo.account_number ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-university me-2"></i>Bank Information
                                        </h6>
                                    </div>
                                    ${bankInfo.account_holder ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Account Holder Name</label>
                                        <div style="color: #1e293b; font-size: 14px;">${bankInfo.account_holder}</div>
                                    </div>
                                    ` : ''}
                                    ${bankInfo.account_number ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Account Number</label>
                                        <div style="color: #1e293b; font-size: 14px;">${bankInfo.account_number}</div>
                                    </div>
                                    ` : ''}
                                    ${bankInfo.ifsc_code ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">IFSC Code</label>
                                        <div style="color: #1e293b; font-size: 14px;">${bankInfo.ifsc_code}</div>
                                    </div>
                                    ` : ''}
                                    ${bankInfo.bank_name ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Bank Name</label>
                                        <div style="color: #1e293b; font-size: 14px;">${bankInfo.bank_name}</div>
                                    </div>
                                    ` : ''}
                                    ` : ''}

                                    
                                    <!-- Additional Documents -->
                                    ${athlete.documents && athlete.documents.length > 0 ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-file-alt me-2"></i>Additional Documents
                                        </h6>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Uploaded Documents</label>
                                        <div class="border rounded p-3" style="background: white;">
                                            ${documentsHtml}
                                        </div>
                                    </div>
                                    ` : ''}
                                    
                                    <!-- Academy Information -->
                                    ${athlete.academy_athlete ? `
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-school me-2"></i>Academy Information
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Name</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.academy_name || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy ID</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.academy_unique_id || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Discipline</label>
                                        <div>${athlete.academy_athlete.discipline && Array.isArray(athlete.academy_athlete.discipline) ? athlete.academy_athlete.discipline.map(d => `<span class="badge bg-primary me-1 mb-1">${d}</span>`).join('') : 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Date of Joining</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.doj || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Period Upto</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.period_upto || 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Type</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.academy_type ? athlete.academy_athlete.academy_type.charAt(0).toUpperCase() + athlete.academy_athlete.academy_type.slice(1).replace('-', ' ') : 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Location Category</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.location_category ? athlete.academy_athlete.location_category.charAt(0).toUpperCase() + athlete.academy_athlete.location_category.slice(1) : 'Not provided'}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Academy Status</label>
                                        <div><span class="badge bg-${athlete.academy_athlete.status === 'active' ? 'success' : 'warning'}" style="font-size: 12px;">${athlete.academy_athlete.status ? athlete.academy_athlete.status.charAt(0).toUpperCase() + athlete.academy_athlete.status.slice(1) : 'N/A'}</span></div>
                                    </div>
                                    ${athlete.academy_athlete.source ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Source</label>
                                        <div><span class="badge bg-info" style="font-size: 12px;">${athlete.academy_athlete.source.charAt(0).toUpperCase() + athlete.academy_athlete.source.slice(1).replace('_', ' ')}</span></div>
                                    </div>
                                    ` : ''}
                                    ${athlete.academy_athlete.mashal_id ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Mashal ID</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.academy_athlete.mashal_id}</div>
                                    </div>
                                    ` : ''}
                                    ${athlete.academy_athlete.transferred_from_academy_id ? `
                                    <div class="col-md-12">
                                        <div class="alert alert-info" style="font-size: 13px;">
                                            <i class="fas fa-info-circle me-2"></i>This athlete was transferred from another academy
                                        </div>
                                    </div>
                                    ` : ''}
                                    ` : ''}
                                    
                                    <!-- Account Status -->
                                    <div class="col-12 mt-4">
                                        <h6 class="fw-bold text-primary mb-3" style="font-size: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">
                                            <i class="fas fa-info-circle me-2"></i>Account Status
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Status</label>
                                        <div><span class="badge bg-${athlete.status === 'active' ? 'success' : 'warning'}" style="font-size: 12px;">${athlete.status ? athlete.status.charAt(0).toUpperCase() + athlete.status.slice(1) : 'N/A'}</span></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Approval Status</label>
                                        <div><span class="badge bg-${athlete.is_approved ? 'success' : 'secondary'}" style="font-size: 12px;">${athlete.is_approved ? 'Approved' : 'Pending'}</span></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Source</label>
                                        <div><span class="badge bg-info" style="font-size: 12px;">${athlete.source ? athlete.source.charAt(0).toUpperCase() + athlete.source.slice(1) : 'Manual'}</span></div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Member Since</label>
                                        <div style="color: #1e293b; font-size: 14px;">${athlete.created_at ? new Date(athlete.created_at).toLocaleDateString('en-IN', {day: 'numeric', month: 'short', year: 'numeric'}) : 'N/A'}</div>
                                    </div>
                                    ${athlete.approved_at ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Approved On</label>
                                        <div style="color: #1e293b; font-size: 14px;">${new Date(athlete.approved_at).toLocaleDateString('en-IN', {day: 'numeric', month: 'short', year: 'numeric'})}</div>
                                    </div>
                                    ` : ''}
                                    ${athlete.updated_at ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Last Updated</label>
                                        <div style="color: #1e293b; font-size: 14px;">${new Date(athlete.updated_at).toLocaleDateString('en-IN', {day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'})}</div>
                                    </div>
                                    ` : ''}
                                    ${athlete.role ? `
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold text-muted" style="font-size: 13px; margin-bottom: 6px;">Role</label>
                                        <div><span class="badge bg-primary" style="font-size: 12px;">${athlete.role.charAt(0).toUpperCase() + athlete.role.slice(1)}</span></div>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.getElementById('athleteDetailsContent').innerHTML = content;
            } else {
                document.getElementById('athleteDetailsContent').innerHTML = '<div class="p-4"><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Athlete not found</div></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('athleteDetailsContent').innerHTML = '<div class="p-4"><div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Error loading athlete details</div></div>';
        });
}
</script>
@endpush