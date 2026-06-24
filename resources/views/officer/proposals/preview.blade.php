@extends('layouts.officer')
@section('title', 'Preview Proposal')
@section('content')
<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i id="toast-icon" class="fas fa-info-circle me-2"></i>
            <strong id="toast-title" class="me-auto">Notification</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body" id="toast-message"></div>
    </div>
</div>

<div class="container-fluid">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo1.jpeg') }}" alt="Logo 1" style="width: 60px; height: 60px; object-fit: contain;">
            <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo 2" style="width: 60px; height: 60px; object-fit: contain;">
            <div>
                <h1 class="h3 mb-0" style="color: var(--text-color);">Edit Proposal</h1>
                <p class="mb-0" style="color: var(--text-muted);">Edit and modify proposal {{ $proposal->proposal_id }}</p>
            </div>
        </div>
        <a href="{{ route('officer.proposals.list') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <!-- Stepper Form -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <!-- Stepper Navigation -->
                    <div class="stepper-wrapper mb-4">
                        <div class="stepper-item active" id="step-1-indicator" onclick="goToStep(1)" style="cursor: pointer;">
                            <div class="step-counter">1</div>
                            <div class="step-name">Tournament Details</div>
                        </div>
                        <div class="stepper-item" id="step-2-indicator" onclick="goToStep(2)" style="cursor: pointer;">
                            <div class="step-counter">2</div>
                            <div class="step-name">Stakeholder Details</div>
                        </div>
                        <div class="stepper-item" id="step-3-indicator" onclick="goToStep(3)" style="cursor: pointer;">
                            <div class="step-counter">3</div>
                            <div class="step-name">Budget</div>
                        </div>
                        <div class="stepper-item" id="step-4-indicator" onclick="goToStep(4)" style="cursor: pointer;">
                            <div class="step-counter">4</div>
                            <div class="step-name">Admin Sanction</div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form id="proposalForm" action="{{ route('officer.proposals.save', $proposal->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Hidden fields for data submission -->
                        <input type="hidden" name="tournament_id" id="hidden_tournament_id" value="{{ $proposal->tournament_id }}">
                        <input type="hidden" name="stakeholders" id="hidden_stakeholders">
                        <input type="hidden" name="budget_details" id="hidden_budget_details">
                        
                        <!-- Step 1: Tournament Details -->
                        <div class="step-content active" id="step-1">
                            <h5 class="mb-4">Tournament Details</h5>
                            
                            <!-- Proposal Head and Tournament Details -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="proposal_head_name" class="form-label">Proposal Head <span class="text-danger">*</span></label>
                                        <select class="form-select" id="proposal_head_name" name="proposal_head_name" required>
                                            <option value="">---Select Proposal Head---</option>
                                            <option value="Foriegn Tournament" {{ $proposal->proposal_head_name == 'Foriegn Tournament' ? 'selected' : '' }}>Foriegn Tournament</option>
                                            <option value="International competition in india" {{ $proposal->proposal_head_name == 'International competition in india' ? 'selected' : '' }}>International competition in india</option>
                                            <option value="National Championship" {{ $proposal->proposal_head_name == 'National Championship' ? 'selected' : '' }}>National Championship</option>
                                            <option value="Coaching Camp" {{ $proposal->proposal_head_name == 'Coaching Camp' ? 'selected' : '' }}>Coaching Camp</option>
                                            <option value="Remuneration to coaches and support staff" {{ $proposal->proposal_head_name == 'Remuneration to coaches and support staff' ? 'selected' : '' }}>Remuneration to coaches and support staff</option>
                                            <option value="Equipment" {{ $proposal->proposal_head_name == 'Equipment' ? 'selected' : '' }}>Equipment</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tournament Selection -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tournament_select" class="form-label">Select Tournament <span class="text-danger">*</span></label>
                                        <select class="form-select" id="tournament_select">
                                            <option value="">-- Select Existing Tournament --</option>
                                            @foreach($tournaments as $tournament)
                                                <option value="{{ $tournament->id }}" {{ $proposal->tournament_id == $tournament->id ? 'selected' : '' }}>{{ $tournament->name }} ({{ $tournament->unique_id }})</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Select a tournament to proceed</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label d-block">&nbsp;</label>
                                        <div class="custom-checkbox-wrapper">
                                            <input type="checkbox" id="enable_edit" class="custom-checkbox-input" disabled>
                                            <label for="enable_edit" class="custom-checkbox-label">
                                                <span class="checkbox-icon">
                                                    <i class="fas fa-check"></i>
                                                </span>
                                                <span class="checkbox-text">Enable editing to modify tournament details</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tournament Details Form (Hidden by default) -->
                            <div id="tournament_details_form" style="display: none;">
                                <div class="card shadow-sm border-0 mt-3">
                                    <div class="card-header">
                                        <h5 class="mb-0" style="color: var(--text-color);">Tournament Information</h5>
                                    </div>
                                    <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tournament_type" class="form-label">Tournament Type</label>
                                            <select class="form-select" id="tournament_type" name="tournament_type">
                                                <option value="">Select Type</option>
                                                <option value="national">National</option>
                                                <option value="international">International</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tournament_name" class="form-label">Tournament Name</label>
                                            <input type="text" class="form-control" id="tournament_name" name="tournament_name" placeholder="Enter tournament name">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="edition" class="form-label">Edition</label>
                                            <input type="text" class="form-control" id="edition" name="edition" placeholder="e.g., 1st, 2nd, 3rd">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="year" class="form-label">Year</label>
                                            <input type="number" class="form-control" id="year" name="year" min="1900" max="2100">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sports" class="form-label">Sports</label>
                                            <select class="form-select" id="sports" name="sports">
                                                <option value="">Select Sport</option>
                                                <option value="football">Football</option>
                                                <option value="cricket">Cricket</option>
                                                <option value="basketball">Basketball</option>
                                                <option value="volleyball">Volleyball</option>
                                                <option value="badminton">Badminton</option>
                                                <option value="tennis">Tennis</option>
                                                <option value="hockey">Hockey</option>
                                                <option value="athletics">Athletics</option>
                                                <option value="swimming">Swimming</option>
                                                <option value="wrestling">Wrestling</option>
                                                <option value="boxing">Boxing</option>
                                                <option value="kabaddi">Kabaddi</option>
                                                <option value="kho-kho">Kho Kho</option>
                                                <option value="table-tennis">Table Tennis</option>
                                                <option value="chess">Chess</option>
                                                <option value="archery">Archery</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="category" class="form-label">Category</label>
                                            <select class="form-select" id="category" name="category">
                                                <option value="">Select Category</option>
                                                <option value="Senior">Senior</option>
                                                <option value="Junior">Junior</option>
                                                <option value="Sub-Junior">Sub-Junior</option>
                                                <option value="Youth">Youth</option>
                                                <option value="Open">Open</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="age_category" class="form-label">Age Category</label>
                                            <select class="form-select" id="age_category" name="age_category[]" multiple size="5">
                                                <option value="" disabled>Select category first</option>
                                            </select>
                                            <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple age categories</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input type="date" class="form-control" id="start_date" name="start_date">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">End Date</label>
                                            <input type="date" class="form-control" id="end_date" name="end_date">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="country" class="form-label">Country</label>
                                            <select class="form-select" id="country" name="country">
                                                <option value="">Select Country</option>
                                                <option value="India">India</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="state" class="form-label">State</label>
                                            <select class="form-select" id="state" name="state">
                                                <option value="">Select country first</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="city" class="form-label">City</label>
                                            <select class="form-select" id="city" name="city">
                                                <option value="">Select state first</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="venue" class="form-label">Venue</label>
                                            <input type="text" class="form-control" id="venue" name="venue" placeholder="Enter venue name">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label">Kit & Equipment Details</label>
                                        <div id="kit_details_container">
                                            <div class="kit-item mb-2">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <input type="text" class="form-control form-control-sm" name="kit_details[0][item]" placeholder="Item">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control form-control-sm" name="kit_details[0][size]" placeholder="Size">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" class="form-control form-control-sm" name="kit_details[0][brand]" placeholder="Brand">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" class="form-control form-control-sm" name="kit_details[0][notes]" placeholder="Notes">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-sm btn-danger remove-kit" style="display: none;"><i class="fas fa-times"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary mt-2" onclick="addKit()"><i class="fas fa-plus me-1"></i>Add Kit</button>
                                    </div>
                                </div>
                                
                                        <!-- Save Button -->
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-success" id="save_tournament_btn">
                                                <i class="fas fa-save me-2"></i>Save Tournament Changes
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tournament Details Display -->
                            <div id="tournament_details_display" style="{{ $proposal->tournament_id ? 'display: block;' : 'display: none;' }}">
                                <div class="card shadow-sm border-0 mt-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0" style="color: var(--text-color);">Selected Tournament Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-sm table-borderless">
                                                    <tr><th width="40%">Tournament Name:</th><td id="display_tournament_name">{{ $proposal->tournament->name ?? 'N/A' }}</td></tr>
                                                    <tr><th>Tournament Type:</th><td id="display_tournament_type">{{ $proposal->tournament->tournament_type ?? 'N/A' }}</td></tr>
                                                    <tr><th>Edition:</th><td id="display_edition">{{ $proposal->tournament->edition ?? 'N/A' }}</td></tr>
                                                    <tr><th>Year:</th><td id="display_year">{{ $proposal->tournament->year ?? 'N/A' }}</td></tr>
                                                    <tr><th>Sports:</th><td id="display_sports">{{ $proposal->tournament->sports ?? 'N/A' }}</td></tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-sm table-borderless">
                                                    <tr><th width="40%">Category:</th><td id="display_category">{{ $proposal->tournament->category ?? 'N/A' }}</td></tr>
                                                    <tr><th>Age Category:</th><td id="display_age_category">{{ is_array($proposal->tournament->age_category ?? null) ? implode(', ', $proposal->tournament->age_category) : ($proposal->tournament->age_category ?? 'N/A') }}</td></tr>
                                                    <tr><th>Start Date:</th><td id="display_start_date">{{ $proposal->tournament->start_date ? $proposal->tournament->start_date->format('d/m/Y') : 'N/A' }}</td></tr>
                                                    <tr><th>End Date:</th><td id="display_end_date">{{ $proposal->tournament->end_date ? $proposal->tournament->end_date->format('d/m/Y') : 'N/A' }}</td></tr>
                                                    <tr><th>Location:</th><td id="display_location">{{ collect([$proposal->tournament->city ?? null, $proposal->tournament->state ?? null, $proposal->tournament->country ?? null])->filter()->implode(', ') ?: 'N/A' }}</td></tr>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Events Section -->
                                        <div class="row mt-3" id="events_section" style="display: none;">
                                            <div class="col-12">
                                                <h6 class="text-primary">Mapped Events:</h6>
                                                <div id="events_list" class="d-flex flex-wrap gap-2">
                                                    <!-- Events will be loaded by JavaScript -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($proposal->step1_comments)
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0">Tournament Details Comments</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $proposal->step1_comments }}</p>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Tournament Brochure -->
                            @if($proposal->tournament_brochure)
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Tournament Brochure</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex gap-2">
                                        <a href="{{ asset('storage/' . $proposal->tournament_brochure) }}" target="_blank" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye me-1"></i>View Brochure
                                        </a>
                                        <a href="{{ asset('storage/' . $proposal->tournament_brochure) }}" download class="btn btn-sm btn-success">
                                            <i class="fas fa-download me-1"></i>Download Brochure
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Return/Comment Section for Step 1 -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-warning">
                                    <h6 class="mb-0">Officer Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Comments <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="step1_comments" rows="3" placeholder="Add your comments here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="button" class="btn btn-warning w-100" onclick="returnProposal(1)">
                                                <i class="fas fa-undo me-2"></i>Return
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            
                            <div class="d-flex justify-content-end mt-3">
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Stakeholder Details -->
                        <div class="step-content" id="step-2">
                            <h5 class="mb-4">Stakeholder Details</h5>
                            
                            <!-- Tabs Navigation -->
                            <ul class="nav nav-tabs mb-4" id="stakeholderTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="athletes-tab" data-bs-toggle="tab" data-bs-target="#athletes" type="button" role="tab">
                                        <i class="fas fa-running me-2"></i>Athlete Details
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="coaches-tab" data-bs-toggle="tab" data-bs-target="#coaches" type="button" role="tab">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>Coach Details
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="managers-tab" data-bs-toggle="tab" data-bs-target="#managers" type="button" role="tab">
                                        <i class="fas fa-user-tie me-2"></i>Manager Details
                                    </button>
                                </li>
                            </ul>
                            
                            <!-- Tabs Content -->
                            <div class="tab-content" id="stakeholderTabContent">
                                <!-- Athletes Tab -->
                                <div class="tab-pane fade show active" id="athletes" role="tabpanel">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Unique ID</th>
                                                            <th>Name</th>
                                                            <th>Scheme</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="athlete_table_body">
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted">No athletes selected</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Coaches Tab -->
                                <div class="tab-pane fade" id="coaches" role="tabpanel">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Unique ID</th>
                                                            <th>Name</th>
                                                            <th>Scheme</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="coach_table_body">
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted">No coaches selected</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Managers Tab -->
                                <div class="tab-pane fade" id="managers" role="tabpanel">
                                    <div class="card shadow-sm border-0">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Unique ID</th>
                                                            <th>Name</th>
                                                            <th>Scheme</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="manager_table_body">
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted">No managers selected</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($proposal->step2_comments)
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0">Stakeholder Details Comments</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $proposal->step2_comments }}</p>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Return/Comment Section for Step 2 -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-warning">
                                    <h6 class="mb-0">Officer Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Comments <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="step2_comments" rows="3" placeholder="Add your comments here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="button" class="btn btn-warning w-100" onclick="returnProposal(2)">
                                                <i class="fas fa-undo me-2"></i>Return
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(1)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Budget -->
                        <div class="step-content" id="step-3">
                            <h5 class="mb-4">Budget Details</h5>
                            
                            <!-- Budget Tabs Navigation -->
                            <ul class="nav nav-tabs mb-4" id="budgetTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="athlete-budget-tab" data-bs-toggle="tab" data-bs-target="#athlete-budget" type="button" role="tab">
                                        <i class="fas fa-running me-2"></i>Athlete Budget
                                        <span class="badge bg-primary ms-2" id="athlete-count">0</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="coach-manager-budget-tab" data-bs-toggle="tab" data-bs-target="#coach-manager-budget" type="button" role="tab">
                                        <i class="fas fa-users me-2"></i>Coach/Manager Budget
                                        <span class="badge bg-success ms-2" id="coach-manager-count">0</span>
                                    </button>
                                </li>
                            </ul>
                            
                            <!-- Budget Tabs Content -->
                            <div class="tab-content" id="budgetTabContent">
                                <!-- Athlete Budget Tab -->
                                <div class="tab-pane fade show active" id="athlete-budget" role="tabpanel">
                                    <!-- Side by Side Budget Sections -->
                                    <div class="row">
                                        <!-- NSF Budget (Readable) -->
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="card shadow-sm border-0 mb-4">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-eye me-2"></i>NSF Athlete Budget (Readable)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="budget-table-container" style="overflow-x: auto; position: relative;">
                                                        <table class="table table-bordered table-hover budget-fixed-table" id="athlete_nsf_budget_table">
                                                            <thead class="table-success">
                                                                <tr>
                                                                    <th class="fixed-column sno-column">S.No</th>
                                                                    <th class="fixed-column budget-head-column">Budget Head</th>
                                                                    <th class="scrollable-header">Players</th>
                                                                    <th class="scrollable-header">Days</th>
                                                                    <th class="scrollable-header">Currency</th>
                                                                    <th class="scrollable-header">Rate</th>
                                                                    <th class="scrollable-header">Conv. Rate</th>
                                                                    <th class="scrollable-header" style="min-width: 120px;">Total (Rs)</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="athlete_nsf_budget_table_body">
                                                                <tr>
                                                                    <td class="fixed-column" colspan="2">Loading...</td>
                                                                    <td colspan="6" class="text-center text-muted">NSF athlete budget details will be loaded here</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="table-success">
                                                                    <th class="fixed-column" colspan="2">Total:</th>
                                                                    <th colspan="6" class="text-end">NSF: <span id="athlete_nsf_total">Rs 0.00</span></th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- NSF Budget (Editable) -->
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="card shadow-sm border-0 mb-4">
                                                <div class="card-header bg-primary text-white">
                                                    <h6 class="mb-0"><i class="fas fa-edit me-2"></i>NSF Athlete Budget (Editable)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="budget-table-container" style="overflow-x: auto; position: relative;">
                                                        <table class="table table-bordered table-hover budget-fixed-table" id="athlete_budget_table">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th class="fixed-column sno-column">S.No</th>
                                                                    <th class="fixed-column budget-head-column">Budget Head</th>
                                                                    <th class="scrollable-header">Players</th>
                                                                    <th class="scrollable-header">Days</th>
                                                                    <th class="scrollable-header">Currency</th>
                                                                    <th class="scrollable-header">Rate</th>
                                                                    <th class="scrollable-header">Conv. Rate</th>
                                                                    <th class="scrollable-header">Total (Rs)</th>
                                                                    <th class="scrollable-header">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="athlete_budget_table_body">
                                                                <tr>
                                                                    <td class="fixed-column" colspan="2">Loading...</td>
                                                                    <td colspan="7" class="text-center text-muted">Athlete budget details will be generated based on selected athletes</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="table-info">
                                                                    <th class="fixed-column" colspan="2">Total:</th>
                                                                    <th colspan="7" class="text-end">Officer: <span id="athlete_total">Rs 0.00</span></th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                    <div class="mt-3">
                                                        <button type="button" class="btn btn-success" onclick="addNewBudgetRow('athlete')">
                                                            <i class="fas fa-plus me-2"></i>Add Row
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Coach/Manager Budget Tab -->
                                <div class="tab-pane fade" id="coach-manager-budget" role="tabpanel">
                                    <!-- Side by Side Budget Sections -->
                                    <div class="row">
                                        <!-- NSF Budget (Readable) -->
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="card shadow-sm border-0 mb-4">
                                                <div class="card-header bg-success text-white">
                                                    <h6 class="mb-0"><i class="fas fa-eye me-2"></i>NSF Coach/Manager Budget (Readable)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="budget-table-container" style="overflow-x: auto; position: relative;">
                                                        <table class="table table-bordered table-hover budget-fixed-table" id="coach_manager_nsf_budget_table">
                                                            <thead class="table-success">
                                                                <tr>
                                                                    <th class="fixed-column sno-column">S.No</th>
                                                                    <th class="fixed-column budget-head-column">Budget Head</th>
                                                                    <th class="scrollable-header">Coach/Manager</th>
                                                                    <th class="scrollable-header">Days</th>
                                                                    <th class="scrollable-header">Currency</th>
                                                                    <th class="scrollable-header">Rate</th>
                                                                    <th class="scrollable-header">Conv. Rate</th>
                                                                    <th class="scrollable-header">Total (Rs)</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="coach_manager_nsf_budget_table_body">
                                                                <tr>
                                                                    <td class="fixed-column" colspan="2">Loading...</td>
                                                                    <td colspan="6" class="text-center text-muted">NSF coach/manager budget details will be loaded here</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="table-success">
                                                                    <th class="fixed-column" colspan="2">Total:</th>
                                                                    <th colspan="6" class="text-end">NSF: <span id="coach_manager_nsf_total">Rs 0.00</span></th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- NSF Budget (Editable) -->
                                        <div class="col-md-6 col-12 mb-3">
                                            <div class="card shadow-sm border-0 mb-4">
                                                <div class="card-header bg-primary text-white">
                                                    <h6 class="mb-0"><i class="fas fa-edit me-2"></i>NSF Coach/Manager Budget (Editable)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="budget-table-container" style="overflow-x: auto; position: relative;">
                                                        <table class="table table-bordered table-hover budget-fixed-table" id="coach_manager_budget_table">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th class="fixed-column sno-column">S.No</th>
                                                                    <th class="fixed-column budget-head-column">Budget Head</th>
                                                                    <th class="scrollable-header">Coach/Manager</th>
                                                                    <th class="scrollable-header">Days</th>
                                                                    <th class="scrollable-header">Currency</th>
                                                                    <th class="scrollable-header">Rate</th>
                                                                    <th class="scrollable-header">Conv. Rate</th>
                                                                    <th class="scrollable-header">Total (Rs)</th>
                                                                    <th class="scrollable-header">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="coach_manager_budget_table_body">
                                                                <tr>
                                                                    <td class="fixed-column" colspan="2">Loading...</td>
                                                                    <td colspan="7" class="text-center text-muted">Coach/Manager budget details will be generated based on selected coaches and managers</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="table-info">
                                                                    <th class="fixed-column" colspan="2">Total:</th>
                                                                    <th colspan="7" class="text-end">Officer: <span id="coach_manager_total">Rs 0.00</span></th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                    <div class="mt-3">
                                                        <button type="button" class="btn btn-success" onclick="addNewBudgetRow('coach_manager')">
                                                            <i class="fas fa-plus me-2"></i>Add Row
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Combined Total Section -->
                            <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Combined Budget Summary</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded">
                                                <h6 class="text-primary">Athlete Budget</h6>
                                                <h4 id="athlete_summary_total" class="text-primary">Rs 0.00</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded">
                                                <h6 class="text-success">Coach/Manager Budget</h6>
                                                <h4 id="coach_manager_summary_total" class="text-success">Rs 0.00</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded bg-light">
                                                <h6 class="text-dark">Grand Total</h6>
                                                <h4 id="grand_total" class="text-dark">Rs 0.00</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="proposed_budget" class="form-label">Proposed Budget (Rs) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="proposed_budget" name="proposed_budget" step="0.01" required readonly value="{{ $proposal->proposed_budget }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="approved_budget" class="form-label">Approved Budget (Rs)</label>
                                        <input type="number" class="form-control" id="approved_budget" name="approved_budget" step="0.01" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            @if($proposal->step3_comments)
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0">Budget Details Comments</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $proposal->step3_comments }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($proposal->budget_comments)
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-secondary text-white">
                                    <h6 class="mb-0">Budget Comments</h6>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $proposal->budget_comments }}</p>
                                </div>
                            </div>
                            @endif
                            
                            <!-- Return/Comment Section for Step 3 -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-warning">
                                    <h6 class="mb-0">Officer Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Comments <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="step3_comments" rows="3" placeholder="Add your comments here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="button" class="btn btn-warning w-100" onclick="returnProposal(3)">
                                                <i class="fas fa-undo me-2"></i>Return
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(4)">
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 4: Admin Sanction -->
                        <div class="step-content" id="step-4">
                           
                            
                            <h5 class="mb-4 text-center">Admin Sanction</h5>
                            
                            <div class="row">
                                <!-- Left Side: Insert Step Data -->
                                <div class="col-md-4">
                                    <div class="card shadow-sm border-0 mb-3">
                                        <div class="card-header bg-secondary text-white">
                                            <h6 class="mb-0"><i class="fas fa-download me-2"></i>Insert Step Data</h6>
                                        </div>
                                        <div class="card-body p-3">
                                            <div class="d-grid gap-2">
                                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="insertStepData(1)" id="step1-btn">
                                                    <i class="fas fa-table me-1"></i>Step 1: Tournament
                                                </button>
                                                <button type="button" class="btn btn-outline-info btn-sm" onclick="insertStepData(2)" id="step2-btn">
                                                    <i class="fas fa-users me-1"></i>Step 2: Stakeholders
                                                </button>
                                                <button type="button" class="btn btn-outline-success btn-sm" onclick="insertStepData(3)" id="step3-btn">
                                                    <i class="fas fa-money-bill me-1"></i>Step 3: Budget
                                                </button>
                                                <hr class="my-2">
                                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="exportEditorContentPDF()">
                                                    <i class="fas fa-file-pdf me-1"></i>Export as PDF
                                                </button>
                                                <button type="button" class="btn btn-outline-warning btn-sm" onclick="exportEditorContentExcel()">
                                                    <i class="fas fa-file-excel me-1"></i>Export as Excel
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Center: Admin Notes & Comments -->
                                <div class="col-md-8">
                                    <div class="card shadow-sm border-0 mb-4">
                                        <div class="card-header bg-primary text-white text-center">
                                            <h6 class="mb-0"><i class="fas fa-edit me-2"></i>Admin Notes & Comments</h6>
                                        </div>
                                        <div class="card-body">
                                            <textarea id="admin-editor" name="admin_editor" style="width: 100%; height: 400px;">
                                                <!-- Content will be populated here -->
                                            </textarea>
                                            <input type="hidden" name="admin_session_content" id="admin_session_content">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Return/Comment Section for Step 4 -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header bg-warning">
                                    <h6 class="mb-0">Officer Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Comments <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="step4_comments" rows="3" placeholder="Add your comments here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="button" class="btn btn-warning w-100" onclick="returnProposal(4)">
                                                <i class="fas fa-undo me-2"></i>Return
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Final Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor 4 -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<!-- PDF Generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
<!-- Excel Generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
// Existing proposal data
const existingProposal = @json($proposal);
const existingStakeholders = @json($proposal->stakeholders);
const existingBudgetDetails = @json($proposal->budgetDetails);

// Debug logging
console.log('=== BUDGET DEBUG INFO ===');
console.log('Existing proposal:', existingProposal);
console.log('Existing stakeholders:', existingStakeholders);
console.log('Existing budget details:', existingBudgetDetails);
console.log('Budget details count:', existingBudgetDetails ? existingBudgetDetails.length : 0);
if (existingBudgetDetails && existingBudgetDetails.length > 0) {
    console.log('First budget detail sample:', existingBudgetDetails[0]);
    console.log('Budget details structure check:');
    existingBudgetDetails.slice(0, 3).forEach((detail, index) => {
        console.log(`Budget ${index + 1}:`, {
            budget_head: detail.budget_head,
            total_players: detail.total_players,
            total_days: detail.total_days,
            currency: detail.currency,
            rate_per_day: detail.rate_per_day,
            total_amount: detail.total_amount
        });
    });
}

// Check if proposal is readonly
const isReadonly = ['return', 'approved'].includes(existingProposal.status);
console.log('Proposal status:', existingProposal.status, 'Readonly mode:', isReadonly);

// Initialize with existing data
let selectedTournamentId = existingProposal.tournament_id;
let tournamentData = null;
let uploadedBrochure = null;

// Categories data from server
const categoriesData = @json($categories ?? []);
console.log('Initial categoriesData:', categoriesData);

// Indian states and cities
const indianStates = {
    'India': ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Delhi', 'Jammu & Kashmir', 'Ladakh', 'Chandigarh', 'Dadra & Nagar Haveli', 'Daman & Diu', 'Lakshadweep', 'Puducherry', 'Andaman & Nicobar Islands']
};

const stateCities = {
    'Bihar': ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Arrah', 'Begusarai', 'Katihar', 'Munger', 'Chhapra', 'Saharsa', 'Sasaram', 'Hajipur', 'Dehri', 'Siwan', 'Motihari', 'Nawada', 'Bagaha', 'Buxar', 'Kishanganj', 'Sitamarhi', 'Jamalpur', 'Jehanabad', 'Aurangabad'],
    'Delhi': ['New Delhi', 'Central Delhi', 'North Delhi', 'South Delhi', 'East Delhi', 'West Delhi', 'North East Delhi', 'North West Delhi', 'South East Delhi', 'South West Delhi', 'Shahdara'],
    'Maharashtra': ['Mumbai', 'Pune', 'Nagpur', 'Thane', 'Nashik', 'Aurangabad', 'Solapur', 'Kolhapur', 'Amravati', 'Nanded']
};

// Selected stakeholders storage - populate with existing data
const selectedStakeholders = {
    athlete: [],
    coach: [],
    manager: []
};

// Check if there's an existing officer proposal and load its stakeholder data
fetch(`/officer/proposals/${existingProposal.id}/data`, {
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
    }
})
.then(response => response.json())
.then(data => {
    if (data.success && data.proposal.officer_data && data.proposal.officer_data.stakeholders_data) {
        // Load officer stakeholder data if exists
        console.log('Loading officer stakeholder data:', data.proposal.officer_data.stakeholders_data);
        data.proposal.officer_data.stakeholders_data.forEach(stakeholder => {
            const type = stakeholder.type === 'scientist' ? 'manager' : stakeholder.type;
            // Find athlete details
            fetch(`/admin/proposals/stakeholder-details/${stakeholder.athlete_id}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(athleteData => {
                if (athleteData) {
                    selectedStakeholders[type].push({
                        id: stakeholder.athlete_id,
                        unique_id: athleteData.unique_id,
                        name: athleteData.name,
                        scheme: stakeholder.scheme || 'cost_to_government'
                    });
                    updateStakeholderTable(type);
                }
            })
            .catch(error => console.error('Error loading athlete details:', error));
        });
    } else {
        // Load original stakeholder data if no officer data exists
        console.log('Loading original stakeholder data');
        existingStakeholders.forEach(stakeholder => {
            const type = stakeholder.stakeholder_type === 'scientist' ? 'manager' : stakeholder.stakeholder_type;
            selectedStakeholders[type].push({
                id: stakeholder.athlete.id,
                unique_id: stakeholder.athlete.unique_id,
                name: stakeholder.athlete.name,
                scheme: stakeholder.scheme || 'cost_to_government'
            });
        });
        // Update tables after loading original data
        ['athlete', 'coach', 'manager'].forEach(type => {
            updateStakeholderTable(type);
        });
    }
})
.catch(error => {
    console.error('Error loading proposal data:', error);
    // Fallback to original stakeholder data
    existingStakeholders.forEach(stakeholder => {
        const type = stakeholder.stakeholder_type === 'scientist' ? 'manager' : stakeholder.stakeholder_type;
        selectedStakeholders[type].push({
            id: stakeholder.athlete.id,
            unique_id: stakeholder.athlete.unique_id,
            name: stakeholder.athlete.name,
            scheme: stakeholder.scheme || 'cost_to_government'
        });
    });
    // Update tables after loading original data
    ['athlete', 'coach', 'manager'].forEach(type => {
        updateStakeholderTable(type);
    });
});

// Tournament selection handler
document.getElementById('tournament_select').addEventListener('change', function() {
    const tournamentId = this.value;
    
    if (!tournamentId) {
        clearTournamentFields();
        return;
    }
    
    selectedTournamentId = tournamentId;
    
    // Fetch tournament details
    fetch(`/officer/tournaments/${tournamentId}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Fetched tournament data:', data);
        tournamentData = data;
        
        // Enable the checkbox
        document.getElementById('enable_edit').disabled = false;
        
        // Hide form if it was visible
        document.getElementById('tournament_details_form').style.display = 'none';
        document.getElementById('enable_edit').checked = false;
        
        // Display tournament details below dropdown
        displayTournamentDetails(data);
        
        // Fetch and display tournament events
        fetchTournamentEvents(tournamentId);
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Failed to fetch tournament details', 'error', 'Error');
    });
});

// Enable/disable editing - Show/Hide form
document.getElementById('enable_edit').addEventListener('change', function() {
    const isChecked = this.checked;
    const formSection = document.getElementById('tournament_details_form');
    const displaySection = document.getElementById('tournament_details_display');
    
    console.log('Checkbox changed:', isChecked);
    console.log('Tournament data:', tournamentData);
    
    if (isChecked && tournamentData) {
        // Hide display section
        if (displaySection) displaySection.style.display = 'none';
        
        // Show form
        formSection.style.display = 'block';
        
        // Wait for form to render
        setTimeout(() => {
            console.log('Full tournament data:', tournamentData);
            
            // Populate fields with tournament data
            document.getElementById('tournament_type').value = tournamentData.tournament_type || '';
            document.getElementById('tournament_name').value = tournamentData.name || '';
            document.getElementById('edition').value = tournamentData.edition || '';
            document.getElementById('year').value = tournamentData.year || '';
            document.getElementById('sports').value = tournamentData.sports || '';
            document.getElementById('category').value = tournamentData.category || '';
            
            // Format dates properly
            let startDateValue = '';
            if (tournamentData.start_date) {
                let startDate = tournamentData.start_date;
                if (typeof startDate === 'object' && startDate.date) {
                    startDateValue = startDate.date.split(' ')[0];
                } else if (typeof startDate === 'string') {
                    startDateValue = startDate.split(' ')[0].split('T')[0];
                }
            }
            if (startDateValue) {
                document.getElementById('start_date').value = startDateValue;
            }
            
            let endDateValue = '';
            if (tournamentData.end_date) {
                let endDate = tournamentData.end_date;
                if (typeof endDate === 'object' && endDate.date) {
                    endDateValue = endDate.date.split(' ')[0];
                } else if (typeof endDate === 'string') {
                    endDateValue = endDate.split(' ')[0].split('T')[0];
                }
            }
            if (endDateValue) {
                document.getElementById('end_date').value = endDateValue;
            }
            
            document.getElementById('country').value = tournamentData.country || '';
            
            // Populate venue
            if (document.getElementById('venue')) {
                document.getElementById('venue').value = tournamentData.venue || '';
            }
            
            // Populate kit details
            if (tournamentData.kit_details && tournamentData.kit_details.length > 0) {
                const container = document.getElementById('kit_details_container');
                container.innerHTML = '';
                kitIndex = 0;
                tournamentData.kit_details.forEach((kit, index) => {
                    const kitItem = document.createElement('div');
                    kitItem.className = 'kit-item mb-2';
                    kitItem.innerHTML = `
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="kit_details[${index}][item]" placeholder="Item" value="${kit.item || ''}">
                            </div>
                            <div class="col-md-2">
                                <input type="text" class="form-control form-control-sm" name="kit_details[${index}][size]" placeholder="Size" value="${kit.size || ''}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="kit_details[${index}][brand]" placeholder="Brand" value="${kit.brand || ''}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="kit_details[${index}][notes]" placeholder="Notes" value="${kit.notes || ''}">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-danger remove-kit" onclick="this.closest('.kit-item').remove(); updateRemoveKitButtons();"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    `;
                    container.appendChild(kitItem);
                    kitIndex++;
                });
                updateRemoveKitButtons();
            }
            
            // Trigger category change to populate age categories
            if (tournamentData.category) {
                populateAgeCategories(tournamentData.category, tournamentData.age_category);
            }
            
            // Trigger country change to populate states
            if (tournamentData.country) {
                populateStates(tournamentData.country, tournamentData.state);
            }
            
            // Apply animation
            formSection.style.opacity = '1';
            formSection.style.transform = 'translateY(0)';
        }, 100);
    } else {
        // Hide form
        formSection.style.opacity = '0';
        formSection.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            formSection.style.display = 'none';
            // Show display section again
            if (displaySection) displaySection.style.display = 'block';
        }, 300);
    }
});

// Category to Age Category mapping
document.getElementById('category').addEventListener('change', function() {
    populateAgeCategories(this.value);
});

function populateAgeCategories(category, selectedValues = []) {
    const ageCategorySelect = document.getElementById('age_category');
    console.log('populateAgeCategories called with:', category, selectedValues);
    console.log('categoriesData:', categoriesData);
    
    ageCategorySelect.innerHTML = '';
    
    if (category && categoriesData && categoriesData[category]) {
        ageCategorySelect.disabled = false;
        const selected = Array.isArray(selectedValues) ? selectedValues : (selectedValues ? [selectedValues] : []);
        console.log('Selected values array:', selected);
        
        categoriesData[category].forEach(item => {
            const option = document.createElement('option');
            option.value = item.name;
            option.textContent = item.name;
            if (selected.includes(item.name)) {
                option.selected = true;
                console.log('Selected age category:', item.name);
            }
            ageCategorySelect.appendChild(option);
        });
    } else {
        ageCategorySelect.disabled = true;
        ageCategorySelect.innerHTML = '<option value="" disabled>Select category first</option>';
    }
}

// Country to State mapping
document.getElementById('country').addEventListener('change', function() {
    populateStates(this.value);
});

function populateStates(country, selectedState = '') {
    const stateSelect = document.getElementById('state');
    const citySelect = document.getElementById('city');
    
    stateSelect.innerHTML = '<option value="">Select state</option>';
    citySelect.innerHTML = '<option value="">Select state first</option>';
    citySelect.disabled = true;
    
    if (country && indianStates[country]) {
        stateSelect.disabled = false;
        indianStates[country].forEach(state => {
            const option = document.createElement('option');
            option.value = state;
            option.textContent = state;
            if (state === selectedState) {
                option.selected = true;
            }
            stateSelect.appendChild(option);
        });
        
        if (selectedState) {
            populateCities(selectedState, tournamentData?.city);
        }
    } else {
        stateSelect.disabled = true;
    }
}

// State to City mapping
document.getElementById('state').addEventListener('change', function() {
    populateCities(this.value);
});

function populateCities(state, selectedCity = '') {
    const citySelect = document.getElementById('city');
    citySelect.innerHTML = '<option value="">Select city</option>';
    
    if (state && stateCities[state]) {
        citySelect.disabled = false;
        stateCities[state].forEach(city => {
            const option = document.createElement('option');
            option.value = city;
            option.textContent = city;
            if (city === selectedCity) {
                option.selected = true;
            }
            citySelect.appendChild(option);
        });
    } else {
        citySelect.disabled = false;
        if (selectedCity) {
            citySelect.innerHTML = `<option value="${selectedCity}" selected>${selectedCity}</option>`;
        }
    }
}

// Kit details management
let kitIndex = 1;

function addKit() {
    const container = document.getElementById('kit_details_container');
    const kitItem = document.createElement('div');
    kitItem.className = 'kit-item mb-2';
    kitItem.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <input type="text" class="form-control form-control-sm" name="kit_details[${kitIndex}][item]" placeholder="Item">
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control form-control-sm" name="kit_details[${kitIndex}][size]" placeholder="Size">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control form-control-sm" name="kit_details[${kitIndex}][brand]" placeholder="Brand">
            </div>
            <div class="col-md-3">
                <input type="text" class="form-control form-control-sm" name="kit_details[${kitIndex}][notes]" placeholder="Notes">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-danger remove-kit" onclick="this.closest('.kit-item').remove(); updateRemoveKitButtons();"><i class="fas fa-times"></i></button>
            </div>
        </div>
    `;
    container.appendChild(kitItem);
    kitIndex++;
    updateRemoveKitButtons();
}

function updateRemoveKitButtons() {
    const kitItems = document.querySelectorAll('.kit-item');
    kitItems.forEach((item, index) => {
        const removeBtn = item.querySelector('.remove-kit');
        if (removeBtn) {
            removeBtn.style.display = kitItems.length > 1 ? 'inline-block' : 'none';
        }
    });
}

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-kit') || e.target.closest('.remove-kit')) {
        updateRemoveKitButtons();
    }
});

// Save tournament changes
document.getElementById('save_tournament_btn').addEventListener('click', function() {
    if (!selectedTournamentId) {
        showToast('No tournament selected', 'warning', 'Selection Required');
        return;
    }
    
    const ageCategorySelect = document.getElementById('age_category');
    const selectedAgeCategories = Array.from(ageCategorySelect.selectedOptions).map(opt => opt.value);
    
    const formData = {
        tournament_type: document.getElementById('tournament_type').value,
        name: document.getElementById('tournament_name').value,
        edition: document.getElementById('edition').value,
        year: document.getElementById('year').value,
        sports: document.getElementById('sports').value,
        category: document.getElementById('category').value,
        age_category: selectedAgeCategories,
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        country: document.getElementById('country').value,
        state: document.getElementById('state').value,
        city: document.getElementById('city').value
    };
    
    fetch(`/admin/tournaments/${selectedTournamentId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        showToast('Tournament updated successfully!', 'success', 'Success');
        tournamentData = {...tournamentData, ...formData};
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Failed to update tournament: ' + error.message, 'error', 'Error');
    });
});

function displayTournamentDetails(data) {
    const displayDiv = document.getElementById('tournament_details_display');
    
    if (!data) {
        displayDiv.style.display = 'none';
        return;
    }
    
    // Format dates
    let startDateFormatted = 'N/A';
    let endDateFormatted = 'N/A';
    
    if (data.start_date) {
        let startDate = data.start_date;
        if (typeof startDate === 'object' && startDate.date) {
            startDateFormatted = new Date(startDate.date).toLocaleDateString('en-GB');
        } else if (typeof startDate === 'string') {
            startDateFormatted = new Date(startDate).toLocaleDateString('en-GB');
        }
    }
    
    if (data.end_date) {
        let endDate = data.end_date;
        if (typeof endDate === 'object' && endDate.date) {
            endDateFormatted = new Date(endDate.date).toLocaleDateString('en-GB');
        } else if (typeof endDate === 'string') {
            endDateFormatted = new Date(endDate).toLocaleDateString('en-GB');
        }
    }
    
    // Populate display fields
    document.getElementById('display_tournament_name').textContent = data.name || 'N/A';
    document.getElementById('display_tournament_type').textContent = data.tournament_type || 'N/A';
    document.getElementById('display_edition').textContent = data.edition || 'N/A';
    document.getElementById('display_year').textContent = data.year || 'N/A';
    document.getElementById('display_sports').textContent = data.sports || data.sport || 'N/A';
    document.getElementById('display_category').textContent = data.category || 'N/A';
    document.getElementById('display_age_category').textContent = Array.isArray(data.age_category) ? data.age_category.join(', ') : (data.age_category || 'N/A');
    document.getElementById('display_start_date').textContent = startDateFormatted;
    document.getElementById('display_end_date').textContent = endDateFormatted;
    document.getElementById('display_location').textContent = [data.city, data.state, data.country].filter(Boolean).join(', ') || 'N/A';
    
    // Display venue if available
    const locationRow = document.getElementById('display_location').closest('tr');
    let venueRow = locationRow.nextElementSibling;
    
    if (data.venue) {
        if (venueRow && venueRow.querySelector('#display_venue')) {
            venueRow.querySelector('#display_venue').textContent = data.venue;
        } else {
            const newVenueRow = document.createElement('tr');
            newVenueRow.innerHTML = `<th width="40%">Venue:</th><td id="display_venue">${data.venue}</td>`;
            locationRow.parentNode.insertBefore(newVenueRow, locationRow.nextSibling);
        }
    } else if (venueRow && venueRow.querySelector('#display_venue')) {
        venueRow.remove();
    }
    
    // Display kit details if available
    const cardBody = document.querySelector('#tournament_details_display .card-body');
    let kitSection = cardBody.querySelector('.kit-details-section');
    
    if (data.kit_details && data.kit_details.length > 0) {
        if (!kitSection) {
            kitSection = document.createElement('div');
            kitSection.className = 'row mt-3 kit-details-section';
            kitSection.innerHTML = `
                <div class="col-12">
                    <h6 class="text-primary"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Size</th>
                                    <th>Brand</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody id="kit_details_tbody">
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
            cardBody.appendChild(kitSection);
        }
        
        const kitTbody = kitSection.querySelector('#kit_details_tbody');
        kitTbody.innerHTML = '';
        data.kit_details.forEach(kit => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td data-label="Item">${kit.item || '-'}</td>
                <td data-label="Size">${kit.size || '-'}</td>
                <td data-label="Brand">${kit.brand || '-'}</td>
                <td data-label="Notes">${kit.notes || '-'}</td>
            `;
            kitTbody.appendChild(row);
        });
    } else if (kitSection) {
        kitSection.remove();
    }
    
    // Show the display div
    displayDiv.style.display = 'block';
}

// Fetch tournament events
function fetchTournamentEvents(tournamentId) {
    if (!tournamentId) return;
    
    fetch(`/officer/tournaments/${tournamentId}/events`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayTournamentEvents(data.events);
        }
    })
    .catch(error => {
        console.error('Error fetching tournament events:', error);
    });
}

// Display tournament events
function fetchTournamentEvents(tournamentId) {
    if (!tournamentId) {
        console.log('No tournament ID provided');
        displayTournamentEvents([]);
        return;
    }
    
    console.log('Fetching events for tournament ID:', tournamentId);
    
    fetch(`/officer/tournaments/${tournamentId}/events`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Tournament events response:', data);
        if (data.success) {
            displayTournamentEvents(data.events || []);
            if (data.message) {
                console.log('Events message:', data.message);
            }
        } else {
            console.error('Failed to fetch events:', data.message);
            displayTournamentEvents([]);
        }
    })
    .catch(error => {
        console.error('Error fetching tournament events:', error);
        displayTournamentEvents([]);
    });
}

function displayTournamentEvents(events) {
    const eventsSection = document.getElementById('events_section');
    const eventsList = document.getElementById('events_list');
    
    console.log('Displaying tournament events:', events);
    
    if (!events || events.length === 0) {
        // Show section but with "No events mapped" message
        eventsList.innerHTML = '<span class="text-muted">No events mapped for this tournament</span>';
        eventsSection.style.display = 'block';
        return;
    }
    
    eventsList.innerHTML = '';
    events.forEach(event => {
        const eventBadge = document.createElement('span');
        eventBadge.className = 'badge bg-primary me-1 mb-1';
        eventBadge.textContent = event;
        eventsList.appendChild(eventBadge);
    });
    
    eventsSection.style.display = 'block';
}

function clearTournamentFields() {
    document.getElementById('tournament_type').value = '';
    document.getElementById('tournament_name').value = '';
    document.getElementById('edition').value = '';
    document.getElementById('year').value = '';
    document.getElementById('sports').value = '';
    document.getElementById('category').value = '';
    document.getElementById('age_category').innerHTML = '<option value="" disabled>Select category first</option>';
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('country').value = '';
    document.getElementById('state').value = '';
    document.getElementById('city').value = '';
    document.getElementById('enable_edit').checked = false;
    document.getElementById('enable_edit').disabled = true;
    document.getElementById('tournament_details_form').style.display = 'none';
    document.getElementById('tournament_details_display').style.display = 'none';
    selectedTournamentId = null;
    tournamentData = null;
}

// Initialize form on page load
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form styles
    const formSection = document.getElementById('tournament_details_form');
    if (formSection) {
        formSection.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        formSection.style.opacity = '0';
        formSection.style.transform = 'translateY(-10px)';
    }
    
    // Disable form if readonly
    if (isReadonly) {
        disableFormElements();
        hideActionButtons();
        showReadonlyMessage();
    }
    
    // Set tournament selection if exists
    if (selectedTournamentId) {
        console.log('Setting tournament selection for ID:', selectedTournamentId);
        document.getElementById('tournament_select').value = selectedTournamentId;
        
        // Fetch tournament details
        fetch(`/officer/tournaments/${selectedTournamentId}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Tournament details fetched:', data);
            tournamentData = data;
            document.getElementById('enable_edit').disabled = false;
            
            // Display tournament details and fetch events
            displayTournamentDetails(data);
            fetchTournamentEvents(selectedTournamentId);
        })
        .catch(error => {
            console.error('Error fetching tournament details:', error);
            // Still try to fetch events even if details fail
            fetchTournamentEvents(selectedTournamentId);
        });
    } else {
        console.log('No tournament ID found in proposal');
    }
    
    // Stakeholder tables will be populated by the fetch callback above
    
    // Populate budget table with existing data
    console.log('=== CALLING populateExistingBudgetTable ===');
    populateExistingBudgetTable();
    console.log('=== populateExistingBudgetTable COMPLETED ===');
    
    // Add event listeners to stakeholder tabs to track visits
    document.getElementById('athletes-tab').addEventListener('click', function() {
        visitedTabs.athletes = true;
    });
    
    document.getElementById('coaches-tab').addEventListener('click', function() {
        visitedTabs.coaches = true;
    });
    
    document.getElementById('managers-tab').addEventListener('click', function() {
        visitedTabs.managers = true;
    });
    
    // Mark athletes tab as visited by default since it's active
    visitedTabs.athletes = true;
    
    // Mark Step 1 as visited by default since it's the initial step
    visitedSteps.step1 = true;
});

function populateExistingBudgetTable() {
    console.log('Populating existing budget table...');
    console.log('Existing budget details:', existingBudgetDetails);
    
    // Calculate counts
    const totalAthletes = selectedStakeholders.athlete.length;
    const totalCoaches = selectedStakeholders.coach.length;
    const totalManagers = selectedStakeholders.manager.length;
    const totalCoachesManagers = totalCoaches + totalManagers;
    
    // Update count badges
    document.getElementById('athlete-count').textContent = totalAthletes;
    document.getElementById('coach-manager-count').textContent = totalCoachesManagers;
    
    // Get all table bodies
    const athleteNsfTableBody = document.getElementById('athlete_nsf_budget_table_body');
    const athleteTableBody = document.getElementById('athlete_budget_table_body');
    const coachManagerNsfTableBody = document.getElementById('coach_manager_nsf_budget_table_body');
    const coachManagerTableBody = document.getElementById('coach_manager_budget_table_body');
    
    // Clear all tables
    if (athleteNsfTableBody) athleteNsfTableBody.innerHTML = '';
    if (athleteTableBody) athleteTableBody.innerHTML = '';
    if (coachManagerNsfTableBody) coachManagerNsfTableBody.innerHTML = '';
    if (coachManagerTableBody) coachManagerTableBody.innerHTML = '';
    
    if (existingBudgetDetails && existingBudgetDetails.length > 0) {
        console.log('Loading existing budget details...');
        
        // Filter budget details by section
        const athleteBudgetDetails = existingBudgetDetails.filter(detail => 
            !detail.section || detail.section === 'athlete'
        );
        const coachManagerBudgetDetails = existingBudgetDetails.filter(detail => 
            detail.section === 'coach_manager'
        );
        
        // Populate NSF (Readable) tables
        if (athleteBudgetDetails.length > 0) {
            athleteBudgetDetails.forEach((detail, index) => {
                addNsfBudgetRow(index + 1, detail, 'athlete');
                addExistingBudgetRow(index + 1, detail, 'athlete');
            });
        } else {
            if (athleteNsfTableBody) athleteNsfTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="6" class="text-center text-muted">No NSF athlete budget details available</td></tr>';
            if (athleteTableBody) athleteTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="7" class="text-center text-muted">No athlete budget details available</td></tr>';
        }
        
        if (coachManagerBudgetDetails.length > 0) {
            coachManagerBudgetDetails.forEach((detail, index) => {
                addNsfBudgetRow(index + 1, detail, 'coach_manager');
                addExistingBudgetRow(index + 1, detail, 'coach_manager');
            });
        } else {
            if (coachManagerNsfTableBody) coachManagerNsfTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="6" class="text-center text-muted">No NSF coach/manager budget details available</td></tr>';
            if (coachManagerTableBody) coachManagerTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="7" class="text-center text-muted">No coach/manager budget details available</td></tr>';
        }
    } else {
        console.log('No existing budget details found, creating empty tables');
        if (athleteNsfTableBody) athleteNsfTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="6" class="text-center text-muted">No NSF budget details available</td></tr>';
        if (athleteTableBody) athleteTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="7" class="text-center text-muted">No budget details available</td></tr>';
        if (coachManagerNsfTableBody) coachManagerNsfTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="6" class="text-center text-muted">No NSF budget details available</td></tr>';
        if (coachManagerTableBody) coachManagerTableBody.innerHTML = '<tr><td class="fixed-column" colspan="2">No budget details</td><td colspan="7" class="text-center text-muted">No budget details available</td></tr>';
    }
    
    // Calculate totals
    calculateNsfSectionTotal('athlete');
    calculateNsfSectionTotal('coach_manager');
    calculateSectionTotal('athlete');
    calculateSectionTotal('coach_manager');
    calculateGrandTotal();
}



// Remove stakeholder from selection
function removeStakeholder(type, id) {
    const index = selectedStakeholders[type].findIndex(s => s.id === id);
    if (index > -1) {
        selectedStakeholders[type].splice(index, 1);
        updateStakeholderTable(type);
        updateBudgetPlayersCount();
    }
}

// Update stakeholder scheme
function updateStakeholderScheme(type, id, scheme) {
    const stakeholder = selectedStakeholders[type].find(s => s.id === id);
    if (stakeholder) {
        stakeholder.scheme = scheme;
    }
}

// Search stakeholder by unique ID
function searchStakeholder(event, type) {
    if (event.key === 'Enter') {
        event.preventDefault();
        manualSearch(type);
    }
}

// Manual search function
function manualSearch(type) {
    const searchInput = document.getElementById(`${type}_search`);
    const uniqueId = searchInput.value.trim();
    
    if (!uniqueId) {
        showToast('Please enter a Unique ID', 'warning', 'Input Required');
        return;
    }
    
    // Check if already selected
    const alreadySelected = selectedStakeholders[type].some(s => s.unique_id && s.unique_id.toLowerCase() === uniqueId.toLowerCase());
    if (alreadySelected) {
        showToast('This ' + type + ' is already added', 'warning', 'Already Selected');
        searchInput.value = '';
        return;
    }
    
    // Fetch from server by unique_id
    const backendType = getBackendType(type);
    const url = `/officer/proposals/stakeholder/search?unique_id=${encodeURIComponent(uniqueId)}&type=${backendType}`;
    
    fetch(url, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.stakeholder) {
            data.stakeholder.scheme = 'cost_to_government';
            selectedStakeholders[type].push(data.stakeholder);
            updateStakeholderTable(type);
            searchInput.value = '';
            showToast(type.charAt(0).toUpperCase() + type.slice(1) + ' added successfully!', 'success', 'Success');
        } else {
            showToast(data.message || 'No ' + type + ' found with Unique ID: ' + uniqueId, 'warning', 'Not Found');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Failed to search. Please try again.', 'error', 'Search Error');
    });
}

// Show add more message
function showAddMoreMessage(type) {
    const searchInput = document.getElementById(`${type}_search`);
    searchInput.focus();
    showToast('Enter Unique ID in the search box above and press Enter to add more ' + type + 's', 'info', 'How to Add');
}

// Map frontend type to backend type
function getBackendType(type) {
    return type;
}

// Add NSF budget row (readonly)
function addNsfBudgetRow(sno, budgetDetail, section = 'athlete') {
    const tableBody = document.getElementById(`${section}_nsf_budget_table_body`);
    if (!tableBody) return;
    
    const row = document.createElement('tr');
    row.className = `nsf-budget-row ${section}-nsf-budget-row`;
    
    const totalAmount = parseFloat(budgetDetail.total_amount || 0);
    
    row.innerHTML = `
        <td class="fixed-column sno-column">${sno}</td>
        <td class="fixed-column budget-head-column"><strong>${budgetDetail.budget_head || 'N/A'}</strong></td>
        <td>${budgetDetail.total_players || 0}</td>
        <td>${budgetDetail.total_days || 0}</td>
        <td>${budgetDetail.currency || 'INR'}</td>
        <td style="min-width: 120px;">Rs ${parseFloat(budgetDetail.rate_per_day || 0).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
        <td>${parseFloat(budgetDetail.conversion_rate || 1.00).toFixed(2)}</td>
        <td><strong>Rs ${totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong></td>
    `;
    tableBody.appendChild(row);
}

// Add existing budget row with data (editable)
function addExistingBudgetRow(sno, budgetDetail, section = 'athlete') {
    const tableBody = document.getElementById(`${section}_budget_table_body`);
    if (!tableBody) return;
    
    const row = document.createElement('tr');
    row.className = `budget-row ${section}-budget-row`;
    
    const totalAmount = parseFloat(budgetDetail.total_amount || 0);
    
    row.innerHTML = `
        <td class="fixed-column sno-column">${sno}</td>
        <td class="fixed-column budget-head-column"><strong>${budgetDetail.budget_head || 'N/A'}</strong></td>
        <td><input type="number" class="form-control form-control-sm" value="${budgetDetail.total_players || 0}" min="0" onchange="calculateRowTotal(this, '${section}')"></td>
        <td><input type="number" class="form-control form-control-sm" value="${budgetDetail.total_days || 0}" min="1" onchange="calculateRowTotal(this, '${section}')"></td>
        <td style="min-width: 100px;">
            <select class="form-select form-select-sm currency-select" onchange="calculateRowTotal(this, '${section}')">
                <option value="INR" ${(budgetDetail.currency || 'INR') === 'INR' ? 'selected' : ''}>INR</option>
                <option value="USD" ${(budgetDetail.currency || 'INR') === 'USD' ? 'selected' : ''}>USD</option>
                <option value="EUR" ${(budgetDetail.currency || 'INR') === 'EUR' ? 'selected' : ''}>EUR</option>
                <option value="GBP" ${(budgetDetail.currency || 'INR') === 'GBP' ? 'selected' : ''}>GBP</option>
            </select>
        </td>
        <td style="min-width: 100px;"><input type="number" class="form-control form-control-sm rate-input" value="${budgetDetail.rate_per_day || 0}" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')" style="min-width: 100px;"></td>
        <td style="min-width: 100px;"><input type="number" class="form-control form-control-sm conversion-rate" value="${budgetDetail.conversion_rate || 1.00}" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')" readonly></td>
        <td style="min-width: 120px;" class="row-total"><strong>Rs ${totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong></td>
        <td>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeBudgetRow(this, '${section}')" title="Remove">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tableBody.appendChild(row);
}

// Calculate combined row total for officer columns
function calculateCombinedRowTotal(element, section = 'athlete') {
    const row = element.closest('tr');
    const players = parseFloat(row.querySelector('.officer-editable:nth-child(9) input').value) || 0;
    const days = parseFloat(row.querySelector('.officer-editable:nth-child(10) input').value) || 0;
    const currency = row.querySelector('.currency-select').value;
    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
    const conversionRateInput = row.querySelector('.conversion-rate');
    
    // Set conversion rate based on currency
    let conversionRate = 1.00;
    if (currency === 'USD') {
        conversionRate = 83.00;
    } else if (currency === 'EUR') {
        conversionRate = 90.00;
    } else if (currency === 'GBP') {
        conversionRate = 105.00;
    }
    
    conversionRateInput.value = conversionRate.toFixed(2);
    
    // Calculate total: players × days × rate × conversion_rate
    const total = players * days * rate * conversionRate;
    
    // Update officer total
    row.querySelector('.officer-total').innerHTML = `<strong>Rs ${total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong>`;
    
    // Update section totals
    calculateCombinedSectionTotal(section);
    calculateGrandTotal();
}

function addBudgetRow(sno, proposalHead, budgetHead, players, days, section = 'athlete') {
    const tableBody = document.getElementById(`${section}_budget_table_body`);
    const row = document.createElement('tr');
    row.className = `budget-row ${section}-budget-row`;
    row.innerHTML = `
        <td data-label="S.No">${sno}</td>
        <td data-label="Budget Head"><strong>${budgetHead}</strong></td>
        <td data-label="Total No of Players"><input type="number" class="form-control form-control-sm" value="${players}" min="0" max="${players}" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Total No of Days"><input type="number" class="form-control form-control-sm" value="${days}" min="1" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Currency">
            <select class="form-select form-select-sm currency-select" onchange="calculateRowTotal(this, '${section}')">
                <option value="INR" selected>INR (Rs)</option>
                <option value="USD">USD ($)</option>
                <option value="EUR">EUR (€)</option>
                <option value="GBP">GBP (£)</option>
            </select>
        </td>
        <td data-label="Rate (per day)"><input type="number" class="form-control form-control-sm rate-input" value="0" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Conversion Rate"><input type="number" class="form-control form-control-sm conversion-rate" value="1.00" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')" readonly></td>
        <td data-label="Total Amount" class="row-total"><strong>Rs 0.00</strong></td>
        <td data-label="Action">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeBudgetRow(this, '${section}')" title="Remove">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tableBody.appendChild(row);
    
    // Calculate initial row total
    calculateRowTotal(row.querySelector('input'), section);
}

function calculateRowTotal(element, section = 'athlete') {
    const row = element.closest('tr');
    const players = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
    const days = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
    const currency = row.querySelector('.currency-select').value;
    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
    const conversionRateInput = row.querySelector('.conversion-rate');
    
    // Set conversion rate based on currency
    let conversionRate = 1.00;
    if (currency === 'USD') {
        conversionRate = 83.00; // Example rate
    } else if (currency === 'EUR') {
        conversionRate = 90.00; // Example rate
    } else if (currency === 'GBP') {
        conversionRate = 105.00; // Example rate
    }
    
    conversionRateInput.value = conversionRate.toFixed(2);
    
    // Calculate total: players × days × rate × conversion_rate
    const total = players * days * rate * conversionRate;
    
    // Update row total
    row.querySelector('.row-total').innerHTML = `<strong>Rs ${total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong>`;
    
    // Update section total and grand total
    calculateSectionTotal(section);
    calculateGrandTotal();
}

// Update budget players count based on stakeholders
function updateBudgetPlayersCount() {
    const totalAthletes = selectedStakeholders.athlete.length;
    const totalCoachesManagers = selectedStakeholders.coach.length + selectedStakeholders.manager.length;
    
    // Update count badges
    document.getElementById('athlete-count').textContent = totalAthletes;
    document.getElementById('coach-manager-count').textContent = totalCoachesManagers;
    
    // Update athlete budget table player counts
    document.querySelectorAll('.athlete-budget-row').forEach(row => {
        const playersInput = row.querySelector('td:nth-child(3) input');
        if (playersInput) {
            playersInput.value = totalAthletes;
            playersInput.max = totalAthletes;
            calculateRowTotal(playersInput, 'athlete');
        }
    });
    
    // Update coach/manager budget table player counts
    document.querySelectorAll('.coach_manager-budget-row').forEach(row => {
        const playersInput = row.querySelector('td:nth-child(3) input');
        if (playersInput) {
            playersInput.value = totalCoachesManagers;
            playersInput.max = totalCoachesManagers;
            calculateRowTotal(playersInput, 'coach_manager');
        }
    });
}

function calculateNsfSectionTotal(section) {
    let sectionTotal = 0;
    document.querySelectorAll(`.${section}-nsf-budget-row`).forEach(row => {
        const totalCell = row.querySelector('td:last-child');
        if (totalCell) {
            const totalText = totalCell.textContent;
            const amount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
            sectionTotal += amount;
        }
    });
    
    // Update NSF section total display
    const nsfTotalElement = document.getElementById(`${section}_nsf_total`);
    if (nsfTotalElement) {
        nsfTotalElement.textContent = `Rs ${sectionTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }
    
    return sectionTotal;
}

function calculateSectionTotal(section) {
    let sectionTotal = 0;
    document.querySelectorAll(`.${section}-budget-row`).forEach(row => {
        const totalText = row.querySelector('.row-total').textContent;
        const amount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        sectionTotal += amount;
    });
    
    // Update section total display
    const sectionTotalElement = document.getElementById(`${section}_total`);
    const sectionSummaryElement = document.getElementById(`${section}_summary_total`);
    
    if (sectionTotalElement) {
        sectionTotalElement.textContent = `Rs ${sectionTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }
    if (sectionSummaryElement) {
        sectionSummaryElement.textContent = `Rs ${sectionTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }
    
    return sectionTotal;
}

// Remove combined budget row
function removeCombinedBudgetRow(button, section = 'athlete') {
    if (!confirm('Are you sure you want to remove this row?')) return;
    
    const row = button.closest('tr');
    row.remove();
    
    // Renumber all rows in this section
    renumberCombinedBudgetRows(section);
    
    // Recalculate totals
    calculateCombinedSectionTotal(section);
    calculateGrandTotal();
}

// Renumber combined budget rows for a specific section
function renumberCombinedBudgetRows(section = 'athlete') {
    const rows = document.querySelectorAll(`.${section}-combined-budget-row`);
    rows.forEach((row, index) => {
        row.querySelector('.sno-column').textContent = index + 1;
    });
}

function calculateGrandTotal() {
    const athleteTotal = calculateSectionTotal('athlete');
    const coachManagerTotal = calculateSectionTotal('coach_manager');
    const grandTotal = athleteTotal + coachManagerTotal;
    
    updateGrandTotal(grandTotal);
}

function updateGrandTotal(total) {
    document.getElementById('grand_total').textContent = `Rs ${total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    document.getElementById('proposed_budget').value = existingProposal.proposed_budget;
    document.getElementById('approved_budget').value = total.toFixed(2);
}

// Update stakeholder table with editable functionality
function updateStakeholderTable(type) {
    const tableBody = document.getElementById(`${type}_table_body`);
    const selected = selectedStakeholders[type];
    
    if (selected.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No ' + type + 's selected</td></tr>';
        updateBudgetPlayersCount();
        return;
    }
    
    tableBody.innerHTML = '';
    selected.forEach((item, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${index + 1}</td>
            <td><strong>${item.unique_id || 'N/A'}</strong></td>
            <td>${item.name || 'N/A'}</td>
            <td>
                <select class="form-select form-select-sm" onchange="updateStakeholderScheme('${type}', ${item.id}, this.value)">
                    <option value="cost_to_government" ${(item.scheme || 'cost_to_government') === 'cost_to_government' ? 'selected' : ''}>Cost to Government</option>
                    <option value="no_cost_to_government" ${(item.scheme || 'cost_to_government') === 'no_cost_to_government' ? 'selected' : ''}>No Cost to Government</option>
                </select>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-info" onclick="previewStakeholder(${item.id})" title="Preview Details">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });
    
    // Update budget players count when stakeholders change
    updateBudgetPlayersCount();
}



// Add new budget row manually
function addNewBudgetRow(section = 'athlete') {
    const tableBody = document.getElementById(`${section}_budget_table_body`);
    const rowCount = tableBody.querySelectorAll('.budget-row').length + 1;
    
    // Get max players for this section
    const maxPlayers = section === 'athlete' ? selectedStakeholders.athlete.length : (selectedStakeholders.coach.length + selectedStakeholders.manager.length);
    
    const row = document.createElement('tr');
    row.className = `budget-row ${section}-budget-row`;
    row.innerHTML = `
        <td class="fixed-column sno-column">${rowCount}</td>
        <td class="fixed-column budget-head-column"><input type="text" class="form-control form-control-sm" placeholder="Budget Head" style="width: 180px;"></td>
        <td><input type="number" class="form-control form-control-sm" value="0" min="0" max="${maxPlayers}" onchange="calculateRowTotal(this, '${section}')"></td>
        <td><input type="number" class="form-control form-control-sm" value="1" min="1" onchange="calculateRowTotal(this, '${section}')"></td>
        <td>
            <select class="form-select form-select-sm currency-select" onchange="calculateRowTotal(this, '${section}')">
                <option value="INR" selected>INR</option>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <option value="GBP">GBP</option>
            </select>
        </td>
        <td><input type="number" class="form-control form-control-sm rate-input" value="0" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')"></td>
        <td><input type="number" class="form-control form-control-sm conversion-rate" value="1.00" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')" readonly></td>
        <td class="row-total"><strong>Rs 0.00</strong></td>
        <td>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeBudgetRow(this, '${section}')" title="Remove">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tableBody.appendChild(row);
    
    // Renumber all rows in this section
    renumberBudgetRows(section);
    
    // Calculate initial row total
    calculateRowTotal(row.querySelector('input'), section);
}

// Remove budget row
function removeBudgetRow(button, section = 'athlete') {
    if (!confirm('Are you sure you want to remove this row?')) return;
    
    const row = button.closest('tr');
    row.remove();
    
    // Renumber all rows in this section
    renumberBudgetRows(section);
    
    // Recalculate totals
    calculateSectionTotal(section);
    calculateGrandTotal();
}

// Renumber budget rows for a specific section
function renumberBudgetRows(section = 'athlete') {
    const rows = document.querySelectorAll(`.${section}-budget-row`);
    rows.forEach((row, index) => {
        row.querySelector('.sno-column').textContent = index + 1;
    });
}



// Track visited stakeholder tabs
let visitedTabs = {
    athletes: false,
    coaches: false,
    managers: false
};

// Track visited steps for validation
let visitedSteps = {
    step1: false,
    step2: false,
    step3: false
};

// Navigation functions
function nextStep(step) {
    // Check if trying to access Step 4 without visiting previous steps
    if (step === 4) {
        if (!visitedSteps.step1 || !visitedSteps.step2 || !visitedSteps.step3) {
            let missingSteps = [];
            if (!visitedSteps.step1) missingSteps.push('Step 1 (Tournament Details)');
            if (!visitedSteps.step2) missingSteps.push('Step 2 (Stakeholder Details)');
            if (!visitedSteps.step3) missingSteps.push('Step 3 (Budget Details)');
            
            showToast(`Please visit ${missingSteps.join(', ')} before accessing Admin Sanction`, 'warning', 'Steps Required');
            return;
        }
    }
    
    // Special handling for step 2 (Stakeholder Details)
    if (step === 3) { // Moving from step 2 to step 3 (Budget)
        // Check if all stakeholder tabs have been visited
        if (!visitedTabs.athletes || !visitedTabs.coaches || !visitedTabs.managers) {
            // Find the first unvisited tab and navigate to it
            if (!visitedTabs.athletes) {
                showStakeholderTab('athletes');
                showToast('Please visit Athlete Details tab first', 'warning', 'Tab Required');
                return;
            } else if (!visitedTabs.coaches) {
                showStakeholderTab('coaches');
                showToast('Please visit Coach Details tab next', 'warning', 'Tab Required');
                return;
            } else if (!visitedTabs.managers) {
                showStakeholderTab('managers');
                showToast('Please visit Manager Details tab to complete stakeholder section', 'warning', 'Tab Required');
                return;
            }
        }
    }
    
    // Mark current step as visited
    if (step >= 1 && step <= 3) {
        visitedSteps[`step${step}`] = true;
    }
    
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.stepper-item').forEach(el => el.classList.remove('active'));
    
    document.getElementById('step-' + step).classList.add('active');
    document.getElementById('step-' + step + '-indicator').classList.add('active');
    
    for (let i = 1; i < step; i++) {
        document.getElementById('step-' + i + '-indicator').classList.add('completed');
    }
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Function to show specific stakeholder tab
function showStakeholderTab(tabName) {
    // First ensure we're on step 2
    if (!document.getElementById('step-2').classList.contains('active')) {
        nextStep(2);
    }
    
    // Then activate the specific tab
    const tabButton = document.getElementById(tabName + '-tab');
    const tabContent = document.getElementById(tabName.replace('s', ''));
    
    if (tabButton && tabContent) {
        // Remove active class from all tabs
        document.querySelectorAll('#stakeholderTabs .nav-link').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelectorAll('.tab-pane').forEach(pane => {
            pane.classList.remove('show', 'active');
        });
        
        // Activate the target tab
        tabButton.classList.add('active');
        tabContent.classList.add('show', 'active');
        
        // Mark tab as visited
        visitedTabs[tabName] = true;
    }
}

function prevStep(step) {
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.stepper-item').forEach(el => el.classList.remove('active'));
    
    document.getElementById('step-' + step).classList.add('active');
    document.getElementById('step-' + step + '-indicator').classList.add('active');
    
    for (let i = 1; i < step; i++) {
        document.getElementById('step-' + i + '-indicator').classList.add('completed');
    }
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function goToStep(step) {
    // Check if trying to access Step 4 without visiting previous steps
    if (step === 4) {
        if (!visitedSteps.step1 || !visitedSteps.step2 || !visitedSteps.step3) {
            let missingSteps = [];
            if (!visitedSteps.step1) missingSteps.push('Step 1 (Tournament Details)');
            if (!visitedSteps.step2) missingSteps.push('Step 2 (Stakeholder Details)');
            if (!visitedSteps.step3) missingSteps.push('Step 3 (Budget Details)');
            
            showToast(`Please visit ${missingSteps.join(', ')} before accessing Admin Sanction`, 'warning', 'Steps Required');
            return;
        }
    }
    
    // Mark current step as visited
    if (step >= 1 && step <= 3) {
        visitedSteps[`step${step}`] = true;
    }
    
    nextStep(step);
    
    // Initialize CKEditor when going to step 4 (if not already initialized)
    if (step === 4 && !editor) {
        setTimeout(() => {
            if (document.getElementById('admin-editor') && !editor) {
                editor = CKEDITOR.replace('admin-editor', {
                    toolbar: [
                        { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                        { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                        { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
                        '/',
                        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat'] },
                        { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
                        { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                        { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                        '/',
                        { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                        { name: 'colors', items: ['TextColor', 'BGColor'] },
                        { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
                    ],
                    height: 400,
                    placeholder: 'Enter admin sanction notes and comments here...'
                });
                
                editor.on('instanceReady', function() {
                    const initialContent = `
                        <div style="text-align: center; margin-bottom: 20px;">
                            <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo" style="width: 60px; height: 60px; object-fit: contain;">
                        </div>
                    `;
                    editor.setData(initialContent);
                });
            }
        }, 100);
    }
}

// Initialize CKEditor
let editor;
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor 4 after DOM is loaded
    setTimeout(() => {
        if (document.getElementById('admin-editor')) {
            editor = CKEDITOR.replace('admin-editor', {
                toolbar: [
                    { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
                    { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                    { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
                    '/',
                    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat'] },
                    { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
                    { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                    { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
                    '/',
                    { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                    { name: 'colors', items: ['TextColor', 'BGColor'] },
                    { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
                ],
                height: 400,
                placeholder: 'Enter admin sanction notes and comments here...'
            });
            
            // Add CSS for styling
            const style = document.createElement('style');
            style.textContent = `
                .admin-card {
                    border: 1px solid #dee2e6;
                    border-radius: 0.375rem;
                    margin-bottom: 1rem;
                }
                .admin-card-header {
                    background-color: #f8f9fa;
                    border-bottom: 1px solid #dee2e6;
                    padding: 0.75rem 1rem;
                    font-weight: 600;
                }
                .admin-card-body {
                    padding: 1rem;
                }
                .admin-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 1rem;
                }
                .admin-table th, .admin-table td {
                    border: 1px solid #dee2e6;
                    padding: 0.5rem;
                    text-align: left;
                }
                .admin-table th {
                    background-color: #f8f9fa;
                    font-weight: 600;
                }
                .budget-fixed-table th:nth-child(4),
                .budget-fixed-table td:nth-child(4) {
                    min-width: 100px !important;
                    width: 100px !important;
                }
                .budget-fixed-table th:nth-child(6),
                .budget-fixed-table td:nth-child(6) {
                    min-width: 120px !important;
                    width: 120px !important;
                }
                .rate-input {
                    min-width: 100px !important;
                    width: 100px !important;
                }
                .budget-table-container {
                    position: relative;
                    overflow-x: auto;
                    max-width: 100%;
                }
                .budget-fixed-table {
                    border-collapse: separate;
                    border-spacing: 0;
                }
                .budget-fixed-table .fixed-column {
                    position: sticky;
                    background: white !important;
                    z-index: 20;
                    border-right: 2px solid #dee2e6 !important;
                }
                .budget-fixed-table .sno-column {
                    left: 0;
                    width: 60px;
                    min-width: 60px;
                }
                .budget-fixed-table .budget-head-column {
                    left: 61px;
                    width: 180px;
                    min-width: 180px;
                }
                .budget-fixed-table thead .fixed-column {
                    background: inherit !important;
                    z-index: 25;
                }
                .budget-fixed-table tfoot .fixed-column {
                    background: inherit !important;
                    z-index: 25;
                }
                .budget-fixed-table tbody .fixed-column {
                    background: white !important;
                    z-index: 20;
                }
                .budget-fixed-table .table-success .fixed-column {
                    background: #d1e7dd !important;
                }
                .budget-fixed-table .table-light .fixed-column {
                    background: #f8f9fa !important;
                }
                .budget-fixed-table .table-info .fixed-column {
                    background: #cff4fc !important;
                }
            `;
            document.head.appendChild(style);
            
            // Set initial content when editor is ready
            editor.on('instanceReady', function() {
                const initialContent = `
                    <div style="text-align: center; margin-bottom: 20px;">
                        <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo" style="width: 60px; height: 60px; object-fit: contain;">
                    </div>
                `;
                editor.setData(initialContent);
            });
        }
    }, 500);
});

// Form submission handler
document.getElementById('proposalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (isReadonly) {
        showToast('This proposal is in readonly mode and cannot be submitted.', 'warning', 'Readonly Mode');
        return;
    }
    
    console.log('Form submission started');
    
    // Get CKEditor content
    if (editor) {
        document.getElementById('admin_session_content').value = editor.getData();
        console.log('Admin session content set');
    }
    

    
    // Collect stakeholders data
    const stakeholdersArray = [];
    ['athlete', 'coach', 'manager'].forEach(type => {
        selectedStakeholders[type].forEach(stakeholder => {
            stakeholdersArray.push({
                athlete_id: stakeholder.id,
                type: type,
                scheme: stakeholder.scheme || 'cost_to_government'
            });
        });
    });
    console.log('Stakeholders collected:', stakeholdersArray);
    
    // Collect budget details from combined tables
    const budgetDetailsArray = [];
    
    // Collect athlete budget details
    document.querySelectorAll('.athlete-budget-row').forEach((row, index) => {
        const budgetHeadElement = row.querySelector('.budget-head-column');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        
        // Skip rows with empty budget head
        if (!budgetHead) {
            console.warn('Skipping athlete row with empty budget head');
            return;
        }
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const conversionRate = parseFloat(row.querySelector('.conversion-rate').value) || 1.00;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        budgetDetailsArray.push({
            budget_head: budgetHead,
            total_players: totalPlayers,
            total_days: totalDays,
            currency: currency,
            rate_per_day: ratePerDay,
            conversion_rate: conversionRate,
            total_amount: totalAmount,
            section: 'athlete',
            stakeholder_type: 'athlete',
            unique_id: 'athlete_' + (index + 1)
        });
    });
    
    // Collect coach/manager budget details
    document.querySelectorAll('.coach_manager-budget-row').forEach((row, index) => {
        const budgetHeadElement = row.querySelector('.budget-head-column');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        
        // Skip rows with empty budget head
        if (!budgetHead) {
            console.warn('Skipping coach/manager row with empty budget head');
            return;
        }
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const conversionRate = parseFloat(row.querySelector('.conversion-rate').value) || 1.00;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        budgetDetailsArray.push({
            budget_head: budgetHead,
            total_players: totalPlayers,
            total_days: totalDays,
            currency: currency,
            rate_per_day: ratePerDay,
            conversion_rate: conversionRate,
            total_amount: totalAmount,
            section: 'coach_manager',
            stakeholder_type: 'coach_manager',
            unique_id: 'coach_manager_' + (index + 1)
        });
    });
    console.log('Budget details collected:', budgetDetailsArray);
    
    // Populate hidden fields
    document.getElementById('hidden_stakeholders').value = JSON.stringify(stakeholdersArray);
    document.getElementById('hidden_budget_details').value = JSON.stringify(budgetDetailsArray);
    
    // Set tournament ID and approved budget
    document.getElementById('hidden_tournament_id').value = selectedTournamentId || existingProposal.tournament_id;
    
    // Add approved budget to form data
    const approvedBudgetInput = document.createElement('input');
    approvedBudgetInput.type = 'hidden';
    approvedBudgetInput.name = 'approved_budget';
    approvedBudgetInput.value = document.getElementById('approved_budget').value || document.getElementById('proposed_budget').value;
    this.appendChild(approvedBudgetInput);
    
    // Collect officer comments from all steps for officer_remarks
    let officerComments = [];
    for (let i = 1; i <= 4; i++) {
        const stepComments = document.getElementById(`step${i}_comments`)?.value?.trim();
        if (stepComments) {
            officerComments.push(`Step ${i}: ${stepComments}`);
        }
    }
    
    // Add officer comments as officer_remarks
    if (officerComments.length > 0) {
        const officerRemarksInput = document.createElement('input');
        officerRemarksInput.type = 'hidden';
        officerRemarksInput.name = 'officer_remarks';
        officerRemarksInput.value = officerComments.join(' | ');
        this.appendChild(officerRemarksInput);
    }
    
    console.log('Form data prepared, submitting...');
    console.log('Form action:', this.action);
    console.log('Stakeholders data:', document.getElementById('hidden_stakeholders').value);
    console.log('Budget data:', document.getElementById('hidden_budget_details').value);
    console.log('Admin session content:', document.getElementById('admin_session_content').value);
    
    // Allow submission even with empty stakeholders for officer approval
    
    // Submit form using fetch to handle response properly
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (response.ok) {
            return response.json();
        }
        return response.json().then(err => Promise.reject(err));
    })
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Proposal submitted successfully!', data.toast_type || 'success', data.toast_title || 'Success');
            setTimeout(() => {
                window.location.href = '/officer/proposals/list';
            }, 1500);
        } else {
            showToast(data.message || 'Failed to submit proposal', 'error', 'Error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Failed to submit proposal: ' + (error.message || 'Please try again.'), 'error', 'Error');
    });
});

// Preview stakeholder details
function previewStakeholder(id) {
    showToast('Preview functionality - Stakeholder ID: ' + id, 'info', 'Preview');
}

// Download functions
function downloadStepPDF(step) {
    const element = getStepElement(step);
    const opt = {
        margin: 1,
        filename: `Step${step}_${existingProposal.proposal_id}.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}

function downloadStepExcel(step) {
    const data = getStepData(step);
    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, `Step${step}`);
    XLSX.writeFile(wb, `Step${step}_${existingProposal.proposal_id}.xlsx`);
}

function getStepElement(step) {
    switch(step) {
        case 1: return document.getElementById('tournament_details_display') || document.querySelector('#step-1 .card');
        case 2: return document.getElementById('stakeholderTabContent');
        case 3: return document.querySelector('#step-3 .row');
        default: return document.getElementById(`step-${step}`);
    }
}

function getStepData(step) {
    switch(step) {
        case 1:
            const tournament = tournamentData || {};
            return [{
                'Field': 'Tournament Name', 'Value': tournament.name || 'N/A'
            }, {
                'Field': 'Tournament Type', 'Value': tournament.tournament_type || 'N/A'
            }, {
                'Field': 'Edition', 'Value': tournament.edition || 'N/A'
            }, {
                'Field': 'Year', 'Value': tournament.year || 'N/A'
            }, {
                'Field': 'Sports', 'Value': tournament.sports || 'N/A'
            }, {
                'Field': 'Category', 'Value': tournament.category || 'N/A'
            }, {
                'Field': 'Location', 'Value': [tournament.city, tournament.state, tournament.country].filter(Boolean).join(', ') || 'N/A'
            }];
        case 2:
            let stakeholderData = [];
            ['athlete', 'coach', 'manager'].forEach(type => {
                selectedStakeholders[type].forEach((stakeholder, index) => {
                    stakeholderData.push({
                        'Type': type.charAt(0).toUpperCase() + type.slice(1),
                        'S.No': index + 1,
                        'Unique ID': stakeholder.unique_id || 'N/A',
                        'Name': stakeholder.name || 'N/A',
                        'Scheme': stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government'
                    });
                });
            });
            return stakeholderData;
        case 3:
            return existingBudgetDetails.map((detail, index) => ({
                'S.No': index + 1,
                'Budget Head': detail.budget_head,
                'Players': detail.total_players,
                'Days': detail.total_days,
                'Currency': detail.currency,
                'Rate': detail.rate_per_day,
                'Conversion Rate': detail.conversion_rate,
                'Total Amount': parseFloat(detail.total_amount).toFixed(2)
            }));
        default:
            return [];
    }
}

// Track inserted steps
let insertedSteps = new Set();

// Insert step data into editor
function insertStepData(step) {
    if (!editor) {
        showToast('Editor not initialized yet. Please wait and try again.', 'warning', 'Editor Loading');
        return;
    }
    
    const stepNames = { 1: 'Tournament Details', 2: 'Stakeholder Details', 3: 'Budget Details' };
    const stepName = stepNames[step];
    
    // Check if step already inserted
    if (insertedSteps.has(step)) {
        showToast(`${stepName} already inserted. Each step can only be added once.`, 'warning', 'Already Added');
        return;
    }
    
    let cardHTML = '';
    
    switch(step) {
        case 1:
            cardHTML = generateTournamentCard();
            break;
        case 2:
            cardHTML = generateStakeholderCard();
            break;
        case 3:
            cardHTML = generateBudgetCard();
            break;
    }
    
    // Insert at the end of editor content
    const currentContent = editor.getData();
    editor.setData(currentContent + '<br><br>' + cardHTML);
    
    // Mark step as inserted and disable button
    insertedSteps.add(step);
    const button = document.getElementById(`step${step}-btn`);
    if (button) {
        button.disabled = true;
        button.classList.remove('btn-outline-primary', 'btn-outline-info', 'btn-outline-success');
        button.classList.add('btn-secondary');
        const icon = button.querySelector('i');
        if (icon) {
            icon.className = 'fas fa-check me-1';
        }
    }
    
    // Show success message
    showToast(`${stepName} inserted successfully!`, 'success', 'Success');
}

// Generate tournament card HTML (same format as proposal details popup)
function generateTournamentCard() {
    const tournament = tournamentData || {};
    return `
        <div style="border: 1px solid #dee2e6; border-radius: 0.375rem; margin-bottom: 1rem;">
            <div style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; padding: 0.75rem 1rem; font-weight: 600;">Step 1: Basic Information</div>
            <div style="padding: 1rem;">
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 1rem; border: 2px solid #000;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #f8f9fa; font-weight: 600; width: 40%;">Field</th>
                            <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #f8f9fa; font-weight: 600;">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Proposal ID:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${existingProposal.proposal_id || 'N/A'}</td></tr>
                        <tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Proposal Head:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${existingProposal.proposal_head_name || 'N/A'}</td></tr>
                        <tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Tournament:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${tournament.name || 'N/A'}</td></tr>
                        <tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Sport:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${tournament.sports || 'N/A'}</td></tr>
                        <tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Category:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${tournament.category || 'N/A'}</td></tr>
                        ${tournament.venue ? `<tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Venue:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${tournament.venue}</td></tr>` : ''}
                        <tr><td style="border: 1px solid #000; padding: 8px; text-align: left; background-color: #f8f9fa; font-weight: 600;">Status:</td><td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;"><span style="background: ${existingProposal.status === 'approved' ? '#28a745' : '#ffc107'}; color: white; padding: 2px 8px; border-radius: 4px;">${existingProposal.status || 'N/A'}</span></td></tr>
                    </tbody>
                </table>
                ${tournament.kit_details && tournament.kit_details.length > 0 ? `
                <div style="margin-top: 15px;">
                    <h6 style="color: #007bff; margin-bottom: 10px;"><i class="fas fa-tshirt" style="margin-right: 8px;"></i>Kit & Equipment Details</h6>
                    <table style="width: 100%; border-collapse: collapse; border: 2px solid #000;">
                        <thead>
                            <tr style="background-color: #f8f9fa;">
                                <th style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: 600;">Item</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: 600;">Size</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: 600;">Brand</th>
                                <th style="border: 1px solid #000; padding: 6px; text-align: center; font-weight: 600;">Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${tournament.kit_details.map(kit => `
                                <tr>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-size: 13px;">${kit.item || '-'}</td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-size: 13px;">${kit.size || '-'}</td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-size: 13px;">${kit.brand || '-'}</td>
                                    <td style="border: 1px solid #000; padding: 6px; text-align: center; font-size: 13px;">${kit.notes || '-'}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
                ` : ''}
            </div>
        </div>
    `;
}

// Generate stakeholder card HTML (same format as proposal details popup)
function generateStakeholderCard() {
    let html = `
        <div style="border: 1px solid #dee2e6; border-radius: 0.375rem; margin-bottom: 1rem;">
            <div style="background-color: #f8f9fa; border-bottom: 1px solid #dee2e6; padding: 0.75rem 1rem; font-weight: 600;">Step 2: Stakeholders Information</div>
            <div style="padding: 1rem;">
                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <div style="background-color: #007bff; color: white; padding: 8px; text-align: center; font-weight: bold; margin-bottom: 10px;">Officer Approved Stakeholders</div>
                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 1rem; border: 2px solid #000;">
                            <thead>
                                <tr>
                                    <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #cce7ff; font-weight: 600;">Type</th>
                                    <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #cce7ff; font-weight: 600;">Name</th>
                                    <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #cce7ff; font-weight: 600;">Unique ID</th>
                                    <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #cce7ff; font-weight: 600;">Email</th>
                                    <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #cce7ff; font-weight: 600;">Phone</th>
                                    <th style="border: 1px solid #000; padding: 8px; text-align: center; background-color: #cce7ff; font-weight: 600;">Scheme</th>
                                </tr>
                            </thead>
                            <tbody>
    `;
    
    // Officer stakeholders only
    if (selectedStakeholders.athlete.length > 0 || selectedStakeholders.coach.length > 0 || selectedStakeholders.manager.length > 0) {
        ['athlete', 'coach', 'manager'].forEach(type => {
            selectedStakeholders[type].forEach(stakeholder => {
                html += `
                    <tr>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;"><span style="background: #17a2b8; color: white; padding: 2px 8px; border-radius: 4px;">${type}</span></td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${stakeholder.name || 'N/A'}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;"><strong>${stakeholder.unique_id || 'N/A'}</strong></td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${stakeholder.email || 'N/A'}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${stakeholder.phone || 'N/A'}</td>
                        <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 14px;">${stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government'}</td>
                    </tr>
                `;
            });
        });
    } else {
        html += `<tr><td colspan="6" style="border: 1px solid #000; padding: 8px; text-align: center; font-style: italic; color: #6c757d;">No officer approved stakeholders</td></tr>`;
    }
    
    html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

// Generate budget card HTML with separate athlete and coach/manager sections
function generateBudgetCard() {
    // Filter budget details by section
    const athleteBudgetDetails = existingBudgetDetails.filter(detail => 
        !detail.section || detail.section === 'athlete'
    );
    const coachManagerBudgetDetails = existingBudgetDetails.filter(detail => 
        detail.section === 'coach_manager'
    );
    
    // Get officer budget details by section
    const officerAthleteBudget = [];
    const officerCoachManagerBudget = [];
    
    document.querySelectorAll('.athlete-budget-row').forEach(row => {
        const budgetHeadElement = row.querySelector('.budget-head-column');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        if (!budgetHead) return;
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        officerAthleteBudget.push({
            budget_head: budgetHead, total_players: totalPlayers, total_days: totalDays,
            currency: currency, rate_per_day: ratePerDay, total_amount: totalAmount
        });
    });
    
    document.querySelectorAll('.coach_manager-budget-row').forEach(row => {
        const budgetHeadElement = row.querySelector('.budget-head-column');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        if (!budgetHead) return;
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        officerCoachManagerBudget.push({
            budget_head: budgetHead, total_players: totalPlayers, total_days: totalDays,
            currency: currency, rate_per_day: ratePerDay, total_amount: totalAmount
        });
    });
    
    let html = `
        <div class="admin-card">
            <div class="admin-card-header">Step 3: Budget Details</div>
            <div class="admin-card-body">
                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <!-- Athlete Budget Section -->
                    <div style="flex: 1;">
                        <div style="background-color: #28a745; color: white; padding: 8px; text-align: center; font-weight: bold; margin-bottom: 10px;">Athlete Budget</div>
                        
                        <!-- Original Proposed Athlete Budget -->
                        <div style="margin-bottom: 15px;">
                            <div style="background-color: #d4edda; padding: 5px; text-align: center; font-weight: bold; border: 1px solid #28a745;">Original Proposed</div>
    `;
    
    if (athleteBudgetDetails.length > 0) {
        const athleteTotal = athleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
        html += `
            <table style="width: 100%; border-collapse: collapse; border: 2px solid #000; margin-bottom: 5px;">
                <thead>
                    <tr style="background-color: #28a745; color: white;">
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">S.No</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Budget Head</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Players</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Days</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Currency</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Rate</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Conv. Rate</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Total</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        athleteBudgetDetails.forEach((item, index) => {
            html += `
                <tr>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${index + 1}</td>
                    <td style="border: 1px solid #000; padding: 4px; font-size: 11px;">${item.budget_head || 'N/A'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_players || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_days || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.currency || 'INR'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                </tr>
            `;
        });
        
        html += `
                    <tr style="background-color: #28a745; color: white;">
                        <td style="border: 1px solid #000; padding: 4px; text-align: center; font-weight: bold; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; text-align: left; font-weight: bold; font-size: 11px;">Total:</td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; text-align: right; font-weight: bold; font-size: 11px;">Rs ${athleteTotal.toLocaleString('en-IN')}</td>
                    </tr>
                </tbody>
            </table>
        `;
    } else {
        html += `<p style="color: #6c757d; font-style: italic; font-size: 12px; text-align: center;">No athlete budget items</p>`;
    }
    
    html += `</div>`;
    
    // Officer Approved Athlete Budget
    if (officerAthleteBudget.length > 0) {
        const officerAthleteTotal = officerAthleteBudget.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
        html += `
            <div>
                <div style="background-color: #cce7ff; padding: 5px; text-align: center; font-weight: bold; border: 1px solid #007bff;">Officer Approved</div>
                <table style="width: 100%; border-collapse: collapse; border: 2px solid #000;">
                    <thead>
                        <tr style="background-color: #007bff; color: white;">
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">S.No</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Budget Head</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Players</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Days</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Currency</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Rate</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Conv. Rate</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        officerAthleteBudget.forEach((item, index) => {
            html += `
                <tr>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${index + 1}</td>
                    <td style="border: 1px solid #000; padding: 4px; font-size: 11px;">${item.budget_head || 'N/A'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_players || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_days || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.currency || 'INR'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">1.00</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                </tr>
            `;
        });
        
        html += `
                        <tr style="background-color: #007bff; color: white;">
                            <td style="border: 1px solid #000; padding: 4px; text-align: center; font-weight: bold; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: left; font-weight: bold; font-size: 11px;">Total:</td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: right; font-weight: bold; font-size: 11px;">Rs ${officerAthleteTotal.toLocaleString('en-IN')}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
    } else {
        html += `
            <div>
                <div style="background-color: #cce7ff; padding: 5px; text-align: center; font-weight: bold; border: 1px solid #007bff;">Officer Approved</div>
                <p style="color: #6c757d; font-style: italic; font-size: 12px; text-align: center; padding: 10px;">No officer approved athlete budget items</p>
            </div>
        `;
    }
    
    html += `
                    </div>
                    
                    <!-- Coach/Manager Budget Section -->
                    <div style="flex: 1;">
                        <div style="background-color: #ffc107; color: black; padding: 8px; text-align: center; font-weight: bold; margin-bottom: 10px;">Coach/Manager Budget</div>
                        
                        <!-- Original Proposed Coach/Manager Budget -->
                        <div style="margin-bottom: 15px;">
                            <div style="background-color: #fff3cd; padding: 5px; text-align: center; font-weight: bold; border: 1px solid #ffc107;">Original Proposed</div>
    `;
    
    if (coachManagerBudgetDetails.length > 0) {
        const coachManagerTotal = coachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
        html += `
            <table style="width: 100%; border-collapse: collapse; border: 2px solid #000; margin-bottom: 5px;">
                <thead>
                    <tr style="background-color: #ffc107; color: black;">
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">S.No</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Budget Head</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Coach/Manager</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Days</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Currency</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Rate</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Conv. Rate</th>
                        <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Total</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        coachManagerBudgetDetails.forEach((item, index) => {
            html += `
                <tr>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${index + 1}</td>
                    <td style="border: 1px solid #000; padding: 4px; font-size: 11px;">${item.budget_head || 'N/A'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_players || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_days || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.currency || 'INR'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                </tr>
            `;
        });
        
        html += `
                    <tr style="background-color: #ffc107; color: black;">
                        <td style="border: 1px solid #000; padding: 4px; text-align: center; font-weight: bold; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; text-align: left; font-weight: bold; font-size: 11px;">Total:</td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                        <td style="border: 1px solid #000; padding: 4px; text-align: right; font-weight: bold; font-size: 11px;">Rs ${coachManagerTotal.toLocaleString('en-IN')}</td>
                    </tr>
                </tbody>
            </table>
        `;
    } else {
        html += `<p style="color: #6c757d; font-style: italic; font-size: 12px; text-align: center;">No coach/manager budget items</p>`;
    }
    
    html += `</div>`;
    
    // Officer Approved Coach/Manager Budget
    if (officerCoachManagerBudget.length > 0) {
        const officerCoachManagerTotal = officerCoachManagerBudget.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
        html += `
            <div>
                <div style="background-color: #d1ecf1; padding: 5px; text-align: center; font-weight: bold; border: 1px solid #17a2b8;">Officer Approved</div>
                <table style="width: 100%; border-collapse: collapse; border: 2px solid #000;">
                    <thead>
                        <tr style="background-color: #17a2b8; color: white;">
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">S.No</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Budget Head</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Coach/Manager</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Days</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Currency</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Rate</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Conv. Rate</th>
                            <th style="border: 1px solid #000; padding: 6px; font-size: 12px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        officerCoachManagerBudget.forEach((item, index) => {
            html += `
                <tr>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${index + 1}</td>
                    <td style="border: 1px solid #000; padding: 4px; font-size: 11px;">${item.budget_head || 'N/A'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_players || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.total_days || 0}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">${item.currency || 'INR'}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: center; font-size: 11px;">1.00</td>
                    <td style="border: 1px solid #000; padding: 4px; text-align: right; font-size: 11px;">Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                </tr>
            `;
        });
        
        html += `
                        <tr style="background-color: #17a2b8; color: white;">
                            <td style="border: 1px solid #000; padding: 4px; text-align: center; font-weight: bold; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: left; font-weight: bold; font-size: 11px;">Total:</td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; font-size: 11px;"></td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: right; font-weight: bold; font-size: 11px;">Rs ${officerCoachManagerTotal.toLocaleString('en-IN')}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        `;
    } else {
        html += `
            <div>
                <div style="background-color: #d1ecf1; padding: 5px; text-align: center; font-weight: bold; border: 1px solid #17a2b8;">Officer Approved</div>
                <p style="color: #6c757d; font-style: italic; font-size: 12px; text-align: center; padding: 10px;">No officer approved coach/manager budget items</p>
            </div>
        `;
    }
    
    html += `
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Summary Section -->
        <div style="margin-top: 20px; padding: 15px; border: 2px solid #007bff; border-radius: 5px; background-color: #f8f9fa;">
            <div style="text-align: center; margin-bottom: 10px;">
                <h4 style="color: #007bff; margin: 0;">Budget Summary</h4>
            </div>
            <div style="display: flex; justify-content: center; text-align: center;">
                <div style="padding: 10px; display: flex; gap: 40px; align-items: center;">
                    <div>
                        <strong style="color: #28a745;">Total NSF:</strong>
                        <span style="font-size: 18px; color: #28a745; margin-left: 10px;">Rs ${((athleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0)) + (coachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0))).toLocaleString('en-IN')}</span>
                    </div>
                    <div>
                        <strong style="color: #007bff;">Total Officer:</strong>
                        <span style="font-size: 18px; color: #007bff; margin-left: 10px;">Rs ${((officerAthleteBudget.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0)) + (officerCoachManagerBudget.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0))).toLocaleString('en-IN')}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

// Generate tournament table HTML (legacy function - keeping for compatibility)
function generateTournamentTable() {
    return generateTournamentCard(); // Use the new card format
}

// Generate stakeholder table HTML
function generateStakeholderTable() {
    let html = '<div style="margin: 25px 0; padding: 20px; background: white; border: 1px solid black;"><h3 style="color: #495057; margin: 0 0 20px 0; text-align: center; font-size: 20px; font-weight: bold; border-bottom: 1px solid black; padding-bottom: 10px;">Stakeholder Details</h3>';
    
    const typeIcons = { athlete: '🏃', coach: '👨‍🏫', manager: '👔' };
    const typeColors = { athlete: '#28a745', coach: '#17a2b8', manager: '#6f42c1' };
    
    ['athlete', 'coach', 'manager'].forEach(type => {
        if (selectedStakeholders[type].length > 0) {
            html += `<div style="margin: 20px 0; background: white; border: 1px solid black;">`;
            html += `<div style="background: ${typeColors[type]}; color: white; padding: 10px 15px; font-weight: bold; font-size: 16px;">${type.charAt(0).toUpperCase() + type.slice(1)}s (${selectedStakeholders[type].length})</div>`;
            html += '<table style="width: 100%; border-collapse: collapse; border: 2px solid black;">';
            html += '<thead><tr><th style="padding: 10px 12px; border: 2px solid black; font-weight: bold; text-align: center; color: blue;">S.No</th><th style="padding: 10px 12px; border: 2px solid black; font-weight: bold; color: blue;">Unique ID</th><th style="padding: 10px 12px; border: 2px solid black; font-weight: bold; color: blue;">Name</th><th style="padding: 10px 12px; border: 2px solid black; font-weight: bold; color: blue;">Scheme</th></tr></thead><tbody>';
            
            selectedStakeholders[type].forEach((stakeholder, index) => {
                const rowBg = index % 2 === 0 ? '#f8f9fa' : 'white';
                const schemeColor = stakeholder.scheme === 'cost_to_government' ? '#28a745' : '#dc3545';
                html += `<tr>
                    <td style="padding: 8px 12px; border: 2px solid black; text-align: center; font-weight: bold; color: blue;">${index + 1}</td>
                    <td style="padding: 8px 12px; border: 2px solid black; font-family: monospace; font-weight: bold; color: blue;">${stakeholder.unique_id || 'N/A'}</td>
                    <td style="padding: 8px 12px; border: 2px solid black; color: blue; font-weight: 500;">${stakeholder.name || 'N/A'}</td>
                    <td style="padding: 8px 12px; border: 2px solid black; color: blue; font-weight: bold;">${stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government'}</td>
                </tr>`;
            });
            
            html += '</tbody></table></div>';
        }
    });
    
    return html + '</div><br>';
}

// Generate budget table HTML (legacy function - keeping for compatibility)
function generateBudgetTable() {
    return generateBudgetCard(); // Use the new card format
}

// Legacy function for backward compatibility
function generateBudgetTableOld() {
    let html = '<div style="margin: 25px 0; padding: 20px; background: white; border: 1px solid black;">';
    html += '<h3 style="color: #495057; margin: 0 0 20px 0; text-align: center; font-size: 20px; font-weight: bold; border-bottom: 1px solid black; padding-bottom: 10px;">Budget Details</h3>';
    
    // NSF Budget Table
    html += '<h4 style="color: #28a745; margin: 20px 0 10px 0; font-weight: bold;">NSF Proposed Budget</h4>';
    html += '<table style="width: 100%; border-collapse: collapse; border: 2px solid black; margin-bottom: 20px;">';
    html += '<thead><tr style="background: #28a745; color: white;"><th style="padding: 10px; border: 2px solid black; text-align: center;">S.No</th><th style="padding: 10px; border: 2px solid black;">Budget Head</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Players</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Days</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Currency</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Rate</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Total Amount</th></tr></thead><tbody>';
    
    let nsfTotal = 0;
    existingBudgetDetails.forEach((detail, index) => {
        nsfTotal += parseFloat(detail.total_amount);
        html += `<tr>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${index + 1}</td>
            <td style="padding: 8px; border: 2px solid black; color: blue;">${detail.budget_head}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.total_players}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.total_days}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.currency}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: right; color: blue;">Rs ${parseFloat(detail.rate_per_day).toLocaleString('en-IN')}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: right; font-weight: bold; color: blue;">Rs ${parseFloat(detail.total_amount).toLocaleString('en-IN')}</td>
        </tr>`;
    });
    
    html += `<tr style="background: #28a745; color: white;"><td colspan="6" style="padding: 10px; border: 2px solid black; text-align: right; font-weight: bold;">NSF TOTAL:</td><td style="padding: 10px; border: 2px solid black; text-align: right; font-weight: bold;">Rs ${nsfTotal.toLocaleString('en-IN')}</td></tr>`;
    html += '</tbody></table>';
    
    // Officer Budget Table
    const officerBudgetDetails = [];
    document.querySelectorAll('#budget_table_body .budget-row').forEach(row => {
        const budgetHeadElement = row.querySelector('td:nth-child(2)');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        if (!budgetHead) return;
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        officerBudgetDetails.push({
            budget_head: budgetHead, total_players: totalPlayers, total_days: totalDays,
            currency: currency, rate_per_day: ratePerDay, total_amount: totalAmount
        });
    });
    
    if (officerBudgetDetails.length > 0) {
        html += '<h4 style="color: #007bff; margin: 20px 0 10px 0; font-weight: bold;">Officer Approved Budget</h4>';
        html += '<table style="width: 100%; border-collapse: collapse; border: 2px solid black;">';
        html += '<thead><tr style="background: #007bff; color: white;"><th style="padding: 10px; border: 2px solid black; text-align: center;">S.No</th><th style="padding: 10px; border: 2px solid black;">Budget Head</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Players</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Days</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Currency</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Rate</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Approved Amount</th></tr></thead><tbody>';
        
        let officerTotal = 0;
        officerBudgetDetails.forEach((detail, index) => {
            officerTotal += parseFloat(detail.total_amount);
            html += `<tr>
                <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${index + 1}</td>
                <td style="padding: 8px; border: 2px solid black; color: blue;">${detail.budget_head}</td>
                <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.total_players}</td>
                <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.total_days}</td>
                <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.currency}</td>
                <td style="padding: 8px; border: 2px solid black; text-align: right; color: blue;">Rs ${parseFloat(detail.rate_per_day).toLocaleString('en-IN')}</td>
                <td style="padding: 8px; border: 2px solid black; text-align: right; font-weight: bold; color: blue;">Rs ${parseFloat(detail.total_amount).toLocaleString('en-IN')}</td>
            </tr>`;
        });
        
        html += `<tr style="background: #007bff; color: white;"><td colspan="6" style="padding: 10px; border: 2px solid black; text-align: right; font-weight: bold;">OFFICER TOTAL:</td><td style="padding: 10px; border: 2px solid black; text-align: right; font-weight: bold;">Rs ${officerTotal.toLocaleString('en-IN')}</td></tr>`;
        html += '</tbody></table>';
        
        // Budget Comparison Summary
        const difference = officerTotal - nsfTotal;
        const diffColor = difference > 0 ? '#dc3545' : (difference < 0 ? '#28a745' : '#6c757d');
        const diffText = difference > 0 ? 'INCREASE' : (difference < 0 ? 'DECREASE' : 'NO CHANGE');
        
        html += '<div style="margin: 20px 0; padding: 15px; background: #f8f9fa; border: 2px solid #dee2e6; border-radius: 5px;">';
        html += '<h5 style="color: #495057; margin: 0 0 10px 0; text-align: center;">Budget Summary</h5>';
        html += `<p style="margin: 5px 0; color: blue;"><strong>NSF Proposed:</strong> Rs ${nsfTotal.toLocaleString('en-IN')}</p>`;
        html += `<p style="margin: 5px 0; color: blue;"><strong>Officer Approved:</strong> Rs ${officerTotal.toLocaleString('en-IN')}</p>`;
        html += `<p style="margin: 5px 0; color: ${diffColor}; font-weight: bold;"><strong>Difference:</strong> Rs ${Math.abs(difference).toLocaleString('en-IN')} (${diffText})</p>`;
        html += '</div>';
    }
    
    html += '</div><br>';
    return html;
}

// Readonly mode functions
function disableFormElements() {
    // Disable all form inputs
    document.querySelectorAll('input, select, textarea, button').forEach(element => {
        if (!element.classList.contains('btn-secondary')) { // Keep back button enabled
            element.disabled = true;
        }
    });
    
    // Make CKEditor readonly if it exists
    if (editor) {
        editor.isReadOnly = true;
    }
}

function hideActionButtons() {
    // Hide all officer action sections
    document.querySelectorAll('.card-header.bg-warning').forEach(header => {
        header.parentElement.style.display = 'none';
    });
    
    // Hide final submit button
    const submitBtn = document.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.style.display = 'none';
    }
}

function showReadonlyMessage() {
    const statusText = existingProposal.status === 'return' ? 'returned for modification' : 'approved';
    const messageDiv = document.createElement('div');
    messageDiv.className = 'alert alert-info alert-dismissible fade show';
    messageDiv.innerHTML = `
        <strong>Information:</strong> This proposal has been ${statusText} and is now in readonly mode.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('.container-fluid').insertBefore(messageDiv, document.querySelector('.row'));
}

// Toast notification function
function showToast(message, type = 'success', title = '') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toast-icon');
    const toastTitle = document.getElementById('toast-title');
    const toastMessage = document.getElementById('toast-message');
    const toastHeader = toast.querySelector('.toast-header');
    
    // Set icon and colors based on type
    const types = {
        success: { icon: 'fa-check-circle', class: 'text-success', title: title || 'Success' },
        error: { icon: 'fa-exclamation-circle', class: 'text-danger', title: title || 'Error' },
        warning: { icon: 'fa-exclamation-triangle', class: 'text-warning', title: title || 'Warning' },
        info: { icon: 'fa-info-circle', class: 'text-info', title: title || 'Information' }
    };
    
    const config = types[type] || types.info;
    toastIcon.className = `fas ${config.icon} me-2 ${config.class}`;
    toastTitle.textContent = config.title;
    toastMessage.textContent = message;
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
    bsToast.show();
}

// Export editor content as PDF
function exportEditorContentPDF() {
    if (!editor) {
        showToast('Text editor not initialized', 'error', 'Editor Error');
        return;
    }
    
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');
    
    // Page settings - Standard dimensions
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    const margin = 20; // Official margin
    const contentWidth = pageWidth - (margin * 2);
    let yPosition = margin;
    
    // Official Header Design
    doc.setLineWidth(1);
    doc.rect(margin, yPosition, contentWidth, 25);
    
    // Government Logo (left)
    try {
        const logoImg = new Image();
        logoImg.src = '{{ asset('images/bssalogo73.png') }}';
        doc.addImage(logoImg, 'PNG', margin + 5, yPosition + 5, 15, 15);
    } catch (e) {
        doc.setFontSize(8);
        doc.setFont('helvetica', 'normal');
        doc.text('GOVT OF BIHAR', margin + 5, yPosition + 8);
        doc.text('SPORTS DEPT', margin + 5, yPosition + 12);
    }
    
    // Main Title (center)
    doc.setFontSize(16);
    doc.setFont('helvetica', 'bold');
    doc.text('BIHAR SPORTS AUTHORITY', pageWidth / 2, yPosition + 10, { align: 'center' });
    doc.setFontSize(12);
    doc.text('ADMIN SANCTION DOCUMENT', pageWidth / 2, yPosition + 16, { align: 'center' });
    
    // Official seal placeholder (right)
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('OFFICIAL SEAL', pageWidth - margin - 25, yPosition + 8);
    doc.text('& SIGNATURE', pageWidth - margin - 25, yPosition + 12);
    
    yPosition += 35;
    
    // Document Info Box
    doc.setLineWidth(0.5);
    doc.rect(margin, yPosition, contentWidth, 20);
    doc.setFontSize(10);
    doc.setFont('helvetica', 'bold');
    doc.text('Document Information:', margin + 5, yPosition + 6);
    doc.setFont('helvetica', 'normal');
    doc.text(`Proposal ID: ${existingProposal.proposal_id}`, margin + 5, yPosition + 11);
    doc.text(`Generated: ${new Date().toLocaleDateString('en-IN')} at ${new Date().toLocaleTimeString('en-IN')}`, margin + 5, yPosition + 16);
    doc.text(`Status: ${existingProposal.status?.toUpperCase() || 'PROCESSING'}`, pageWidth - margin - 40, yPosition + 11);
    
    yPosition += 30;
    
    // Get editor content and clean it
    const editorContent = editor.getData();
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = editorContent;
    
    // Process content sections
    const sections = tempDiv.querySelectorAll('.admin-card, p, h1, h2, h3, h4, h5, h6, table');
    
    sections.forEach(section => {
        if (yPosition > pageHeight - 30) {
            doc.addPage();
            yPosition = margin;
        }
        
        if (section.classList.contains('admin-card')) {
            // Process admin cards (tournament, stakeholder, budget)
            const header = section.querySelector('.admin-card-header');
            const body = section.querySelector('.admin-card-body');
            
            if (header) {
                doc.setFontSize(11);
                doc.setFont('helvetica', 'bold');
                doc.text(header.textContent.trim(), margin, yPosition);
                yPosition += 6;
            }
            
            if (body) {
                const tables = body.querySelectorAll('table');
                tables.forEach(table => {
                    yPosition = processTable(doc, table, yPosition, margin, contentWidth, pageHeight);
                });
                
                const paragraphs = body.querySelectorAll('p');
                paragraphs.forEach(p => {
                    if (p.textContent.trim()) {
                        yPosition = processText(doc, p.textContent.trim(), yPosition, margin, contentWidth, pageHeight);
                    }
                });
            }
            yPosition += 5;
        } else if (section.tagName === 'TABLE') {
            yPosition = processComprehensiveTable(doc, section, yPosition, margin, contentWidth, pageHeight);
        } else if (['H1', 'H2', 'H3', 'H4', 'H5', 'H6'].includes(section.tagName)) {
            const fontSize = 12 - (parseInt(section.tagName.charAt(1)) * 0.5);
            doc.setFontSize(fontSize);
            doc.setFont('helvetica', 'bold');
            yPosition = processText(doc, section.textContent.trim(), yPosition, margin, contentWidth, pageHeight);
        } else if (section.tagName === 'P' && section.textContent.trim()) {
            doc.setFontSize(9);
            doc.setFont('helvetica', 'normal');
            yPosition = processText(doc, section.textContent.trim(), yPosition, margin, contentWidth, pageHeight);
        }
    });
    
    // Official Footer
    const footerY = pageHeight - 25;
    doc.setLineWidth(0.5);
    doc.line(margin, footerY, pageWidth - margin, footerY);
    doc.setFontSize(8);
    doc.setFont('helvetica', 'normal');
    doc.text('This is a computer generated document and does not require physical signature.', pageWidth / 2, footerY + 5, { align: 'center' });
    doc.text(`Bihar Sports Authority | Generated on ${new Date().toLocaleDateString('en-IN')}`, pageWidth / 2, footerY + 10, { align: 'center' });
    doc.text('For official use only - Confidential Document', pageWidth / 2, footerY + 15, { align: 'center' });
    
    // Save PDF with official naming
    doc.save(`BSA_Admin_Sanction_${existingProposal.proposal_id}_${new Date().toISOString().split('T')[0]}.pdf`);
    showToast('Official PDF exported successfully!', 'success', 'Export Complete');
}

// Helper function to process tables
function processTable(doc, table, yPosition, margin, contentWidth, pageHeight) {
    const rows = Array.from(table.querySelectorAll('tr'));
    if (rows.length === 0) return yPosition;
    
    const tableData = [];
    const headers = [];
    
    // Extract headers
    const headerRow = rows[0];
    const headerCells = headerRow.querySelectorAll('th, td');
    headerCells.forEach(cell => {
        headers.push(cell.textContent.trim());
    });
    
    // Extract data rows
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.querySelectorAll('td');
        const rowData = [];
        cells.forEach((cell, cellIndex) => {
            let cellText = cell.textContent.trim();
            
            // Check if this is a total row (footer)
            const isFooterRow = row.closest('tfoot') !== null;
            
            if (isFooterRow) {
                // Handle footer row - move total to last column
                if (cellIndex === 0 || cellIndex === 1) {
                    // First two columns show "Total:"
                    cellText = cellIndex === 1 ? 'Total:' : '';
                } else if (cellIndex === cells.length - 1) {
                    // Last column shows the total amount
                    const totalMatch = cellText.match(/Rs\s*([\d,]+(?:\.\d{2})?)|Total:\s*Rs\s*([\d,]+(?:\.\d{2})?)/); 
                    if (totalMatch) {
                        const amount = parseFloat((totalMatch[1] || totalMatch[2]).replace(/,/g, ''));
                        cellText = `Rs${amount.toLocaleString('en-IN')}`;
                    } else {
                        // Extract from any cell that has the total
                        const anyTotal = Array.from(cells).find(c => c.textContent.includes('Rs'));
                        if (anyTotal) {
                            const match = anyTotal.textContent.match(/Rs\s*([\d,]+(?:\.\d{2})?)/); 
                            if (match) {
                                const amount = parseFloat(match[1].replace(/,/g, ''));
                                cellText = `Rs${amount.toLocaleString('en-IN')}`;
                            }
                        }
                    }
                } else {
                    // Middle columns are empty in total row
                    cellText = '';
                }
            } else {
                // Regular data row - fix total column
                if (headers[cellIndex] && headers[cellIndex].toLowerCase().includes('total')) {
                    const amountMatch = cellText.match(/Rs\s*([\d,]+(?:\.\d{2})?)/); 
                    if (amountMatch) {
                        const amount = parseFloat(amountMatch[1].replace(/,/g, ''));
                        cellText = `Rs${amount.toLocaleString('en-IN')}`;
                    }
                }
            }
            
            rowData.push(cellText);
        });
        if (rowData.length > 0) {
            tableData.push(rowData);
        }
    }
    
    // Create table with autoTable - Enhanced full width
    doc.autoTable({
        head: [headers],
        body: tableData,
        startY: yPosition,
        margin: { left: margin, right: margin },
        tableWidth: contentWidth,
        styles: {
            fontSize: 8,
            cellPadding: 2,
            overflow: 'linebreak',
            halign: 'left',
            valign: 'middle'
        },
        headStyles: {
            fillColor: [40, 167, 69],
            textColor: 255,
            fontStyle: 'bold',
            fontSize: 9
        },
        alternateRowStyles: {
            fillColor: [248, 249, 250]
        },
        bodyStyles: {
            lineColor: [0, 0, 0],
            lineWidth: 0.1
        },
        columnStyles: {
            0: { cellWidth: 'auto', minCellWidth: 12 },
            1: { cellWidth: 'auto', minCellWidth: 30 }
        },
        theme: 'grid',
        didDrawPage: function(data) {
            yPosition = data.cursor.y + 3;
        }
    });
    
    return doc.lastAutoTable.finalY + 5;
}

// Helper function to process comprehensive tables with enhanced formatting
function processComprehensiveTable(doc, table, yPosition, margin, contentWidth, pageHeight) {
    const rows = Array.from(table.querySelectorAll('tr'));
    if (rows.length === 0) return yPosition;
    
    const tableData = [];
    const headers = [];
    
    // Extract headers
    const headerRow = rows[0];
    const headerCells = headerRow.querySelectorAll('th, td');
    headerCells.forEach(cell => {
        headers.push(cell.textContent.trim());
    });
    
    // Extract data rows
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const cells = row.querySelectorAll('td');
        const rowData = [];
        cells.forEach(cell => {
            rowData.push(cell.textContent.trim());
        });
        if (rowData.length > 0) {
            tableData.push(rowData);
        }
    }
    
    // Create comprehensive table with enhanced styling
    doc.autoTable({
        head: [headers],
        body: tableData,
        startY: yPosition,
        margin: { left: margin, right: margin },
        tableWidth: contentWidth,
        styles: {
            fontSize: 8,
            cellPadding: 3,
            overflow: 'linebreak',
            halign: 'center',
            valign: 'middle',
            lineColor: [0, 0, 0],
            lineWidth: 0.3
        },
        headStyles: {
            fillColor: [248, 249, 250],
            textColor: [0, 0, 0],
            fontStyle: 'bold',
            fontSize: 9,
            halign: 'center'
        },
        alternateRowStyles: {
            fillColor: [248, 249, 250]
        },
        bodyStyles: {
            lineColor: [0, 0, 0],
            lineWidth: 0.3
        },
        columnStyles: {
            0: { cellWidth: 'auto', minCellWidth: 20, halign: 'center' },
            1: { cellWidth: 'auto', minCellWidth: 35, halign: 'left' }
        },
        theme: 'grid',
        didDrawPage: function(data) {
            yPosition = data.cursor.y + 3;
        }
    });
    
    return doc.lastAutoTable.finalY + 5;
}

// Helper function to process text with word wrapping - Enhanced
function processText(doc, text, yPosition, margin, contentWidth, pageHeight) {
    const lines = doc.splitTextToSize(text, contentWidth);
    
    lines.forEach(line => {
        if (yPosition > pageHeight - 20) {
            doc.addPage();
            yPosition = margin + 5;
        }
        doc.text(line, margin, yPosition);
        yPosition += 5;
    });
    
    return yPosition + 3;
}

// Export editor content as Excel
function exportEditorContentExcel() {
    try {
        if (typeof XLSX === 'undefined') {
            alert('Excel library not loaded. Please refresh the page and try again.');
            return;
        }
        
        const wb = XLSX.utils.book_new();
        
        // Get the exact content from Admin Notes & Comments editor
        const adminContent = editor ? editor.getData() : '';
        const adminTextContent = adminContent.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim();
        
        // Step 1: Tournament Details
        const tournament = tournamentData || {};
        const tournamentData_sheet = [{
            'Field': 'Proposal ID', 'Value': existingProposal.proposal_id || 'N/A'
        }, {
            'Field': 'Proposal Head', 'Value': existingProposal.proposal_head_name || 'N/A'
        }, {
            'Field': 'Tournament Name', 'Value': tournament.name || 'N/A'
        }, {
            'Field': 'Tournament Type', 'Value': tournament.tournament_type || 'N/A'
        }, {
            'Field': 'Edition', 'Value': tournament.edition || 'N/A'
        }, {
            'Field': 'Year', 'Value': tournament.year || 'N/A'
        }, {
            'Field': 'Sports', 'Value': tournament.sports || 'N/A'
        }, {
            'Field': 'Category', 'Value': tournament.category || 'N/A'
        }, {
            'Field': 'Venue', 'Value': tournament.venue || 'N/A'
        }, {
            'Field': 'Status', 'Value': existingProposal.status || 'N/A'
        }];
        
        // Step 2: Stakeholders Details
        const stakeholdersData_sheet = [];
        if (selectedStakeholders) {
            ['athlete', 'coach', 'manager'].forEach(type => {
                if (selectedStakeholders[type] && selectedStakeholders[type].length > 0) {
                    selectedStakeholders[type].forEach((stakeholder, index) => {
                        stakeholdersData_sheet.push({
                            'Type': type.charAt(0).toUpperCase() + type.slice(1),
                            'S.No': index + 1,
                            'Unique ID': stakeholder.unique_id || 'N/A',
                            'Name': stakeholder.name || 'N/A',
                            'Email': stakeholder.email || 'N/A',
                            'Phone': stakeholder.phone || 'N/A',
                            'Scheme': stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government'
                        });
                    });
                }
            });
        }
        
        // Step 3: Original Proposed Budget (NSF)
        const proposedBudgetData_sheet = [];
        let proposedTotal = 0;
        
        if (existingBudgetDetails && existingBudgetDetails.length > 0) {
            existingBudgetDetails.forEach((item, index) => {
                const amount = parseFloat(item.total_amount || 0);
                proposedTotal += amount;
                proposedBudgetData_sheet.push({
                    'S.No': index + 1,
                    'Budget Head': item.budget_head || 'N/A',
                    'Total Players': item.total_players || 0,
                    'Total Days': item.total_days || 0,
                    'Currency': item.currency || 'INR',
                    'Rate Per Day': parseFloat(item.rate_per_day || 0).toFixed(2),
                    'Conversion Rate': parseFloat(item.conversion_rate || 1).toFixed(2),
                    'Total Amount': amount.toFixed(2)
                });
            });
            
            // Add total row
            proposedBudgetData_sheet.push({
                'S.No': 'TOTAL',
                'Budget Head': 'GRAND TOTAL',
                'Total Players': '',
                'Total Days': '',
                'Currency': '',
                'Rate Per Day': '',
                'Conversion Rate': '',
                'Total Amount': proposedTotal.toFixed(2)
            });
        }
        
        // Step 4: Officer Approved Budget
        const officerBudgetDetails = [];
        let officerTotal = 0;
        
        document.querySelectorAll('#budget_table_body .budget-row').forEach(row => {
            const budgetHeadElement = row.querySelector('td:nth-child(2)');
            const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
            if (!budgetHead) return;
            
            const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
            const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
            const currency = row.querySelector('.currency-select').value;
            const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
            const conversionRate = parseFloat(row.querySelector('.conversion-rate').value) || 1.00;
            const totalText = row.querySelector('.row-total').textContent;
            const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
            
            officerTotal += totalAmount;
            officerBudgetDetails.push({
                'S.No': officerBudgetDetails.length + 1,
                'Budget Head': budgetHead,
                'Total Players': totalPlayers,
                'Total Days': totalDays,
                'Currency': currency,
                'Rate Per Day': parseFloat(ratePerDay).toFixed(2),
                'Conversion Rate': parseFloat(conversionRate).toFixed(2),
                'Approved Amount': totalAmount.toFixed(2)
            });
        });
        
        // Add total row for officer budget
        if (officerBudgetDetails.length > 0) {
            officerBudgetDetails.push({
                'S.No': 'TOTAL',
                'Budget Head': 'OFFICER APPROVED TOTAL',
                'Total Players': '',
                'Total Days': '',
                'Currency': '',
                'Rate Per Day': '',
                'Conversion Rate': '',
                'Approved Amount': officerTotal.toFixed(2)
            });
        }
        
        // Create worksheets with exact data
        const tournamentWs = XLSX.utils.json_to_sheet(tournamentData_sheet);
        XLSX.utils.book_append_sheet(wb, tournamentWs, 'Tournament Details');
        
        // Kit Details Sheet
        if (tournament.kit_details && tournament.kit_details.length > 0) {
            const kitDetailsData_sheet = tournament.kit_details.map((kit, index) => ({
                'S.No': index + 1,
                'Item': kit.item || '-',
                'Size': kit.size || '-',
                'Brand': kit.brand || '-',
                'Notes': kit.notes || '-'
            }));
            const kitDetailsWs = XLSX.utils.json_to_sheet(kitDetailsData_sheet);
            XLSX.utils.book_append_sheet(wb, kitDetailsWs, 'Kit Details');
        }
        
        if (stakeholdersData_sheet.length > 0) {
            const stakeholdersWs = XLSX.utils.json_to_sheet(stakeholdersData_sheet);
            XLSX.utils.book_append_sheet(wb, stakeholdersWs, 'Stakeholders');
        } else {
            const emptyStakeholdersWs = XLSX.utils.json_to_sheet([{'Message': 'No stakeholders data available'}]);
            XLSX.utils.book_append_sheet(wb, emptyStakeholdersWs, 'Stakeholders');
        }
        
        // Separate budget data by sections
        const proposedAthleteBudgetData_sheet = [];
        const proposedCoachManagerBudgetData_sheet = [];
        
        if (existingBudgetDetails && existingBudgetDetails.length > 0) {
            existingBudgetDetails.forEach((item, index) => {
                const amount = parseFloat(item.total_amount || 0);
                const budgetItem = {
                    'S.No': index + 1,
                    'Budget Head': item.budget_head || 'N/A',
                    'Total Players': item.total_players || 0,
                    'Total Days': item.total_days || 0,
                    'Currency': item.currency || 'INR',
                    'Rate Per Day': parseFloat(item.rate_per_day || 0).toFixed(2),
                    'Conversion Rate': parseFloat(item.conversion_rate || 1).toFixed(2),
                    'Total Amount': amount.toFixed(2)
                };
                
                if (!item.section || item.section === 'athlete') {
                    proposedAthleteBudgetData_sheet.push(budgetItem);
                } else if (item.section === 'coach_manager') {
                    const coachManagerBudgetItem = {
                        'S.No': index + 1,
                        'Budget Head': item.budget_head || 'N/A',
                        'Total Coach/Manager': item.total_players || 0,
                        'Total Days': item.total_days || 0,
                        'Currency': item.currency || 'INR',
                        'Rate Per Day': parseFloat(item.rate_per_day || 0).toFixed(2),
                        'Conversion Rate': parseFloat(item.conversion_rate || 1).toFixed(2),
                        'Total Amount': amount.toFixed(2)
                    };
                    proposedCoachManagerBudgetData_sheet.push(coachManagerBudgetItem);
                }
            });
        }
        
        // Officer approved budget data by sections
        const officerAthleteBudgetDetails = [];
        const officerCoachManagerBudgetDetails = [];
        
        document.querySelectorAll('.athlete-budget-row').forEach((row, index) => {
            const budgetHeadElement = row.querySelector('.budget-head-column');
            const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
            if (!budgetHead) return;
            
            const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
            const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
            const currency = row.querySelector('.currency-select').value;
            const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
            const conversionRate = parseFloat(row.querySelector('.conversion-rate').value) || 1.00;
            const totalText = row.querySelector('.row-total').textContent;
            const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
            
            officerAthleteBudgetDetails.push({
                'S.No': index + 1,
                'Budget Head': budgetHead,
                'Total Players': totalPlayers,
                'Total Days': totalDays,
                'Currency': currency,
                'Rate Per Day': parseFloat(ratePerDay).toFixed(2),
                'Conversion Rate': parseFloat(conversionRate).toFixed(2),
                'Approved Amount': totalAmount.toFixed(2)
            });
        });
        
        document.querySelectorAll('.coach_manager-budget-row').forEach((row, index) => {
            const budgetHeadElement = row.querySelector('.budget-head-column');
            const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
            if (!budgetHead) return;
            
            const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
            const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
            const currency = row.querySelector('.currency-select').value;
            const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
            const conversionRate = parseFloat(row.querySelector('.conversion-rate').value) || 1.00;
            const totalText = row.querySelector('.row-total').textContent;
            const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
            
            officerCoachManagerBudgetDetails.push({
                'S.No': index + 1,
                'Budget Head': budgetHead,
                'Total Coach/Manager': totalPlayers,
                'Total Days': totalDays,
                'Currency': currency,
                'Rate Per Day': parseFloat(ratePerDay).toFixed(2),
                'Conversion Rate': parseFloat(conversionRate).toFixed(2),
                'Approved Amount': totalAmount.toFixed(2)
            });
        });
        
        // Add Original Proposed Budget sheets
        if (proposedAthleteBudgetData_sheet.length > 0) {
            const proposedAthleteBudgetWs = XLSX.utils.json_to_sheet(proposedAthleteBudgetData_sheet);
            XLSX.utils.book_append_sheet(wb, proposedAthleteBudgetWs, 'Original Athlete Budget');
        } else {
            const emptyAthleteBudgetWs = XLSX.utils.json_to_sheet([{'Message': 'No original athlete budget data available'}]);
            XLSX.utils.book_append_sheet(wb, emptyAthleteBudgetWs, 'Original Athlete Budget');
        }
        
        if (proposedCoachManagerBudgetData_sheet.length > 0) {
            const proposedCoachManagerBudgetWs = XLSX.utils.json_to_sheet(proposedCoachManagerBudgetData_sheet);
            XLSX.utils.book_append_sheet(wb, proposedCoachManagerBudgetWs, 'Original Coach-Manager Budget');
        } else {
            const emptyCoachManagerBudgetWs = XLSX.utils.json_to_sheet([{'Message': 'No original coach/manager budget data available'}]);
            XLSX.utils.book_append_sheet(wb, emptyCoachManagerBudgetWs, 'Original Coach-Manager Budget');
        }
        
        // Add Officer Approved Budget sheets
        if (officerAthleteBudgetDetails.length > 0) {
            const officerAthleteBudgetWs = XLSX.utils.json_to_sheet(officerAthleteBudgetDetails);
            XLSX.utils.book_append_sheet(wb, officerAthleteBudgetWs, 'Officer Athlete Budget');
        } else {
            const emptyOfficerAthleteBudgetWs = XLSX.utils.json_to_sheet([{'Message': 'No officer approved athlete budget data available'}]);
            XLSX.utils.book_append_sheet(wb, emptyOfficerAthleteBudgetWs, 'Officer Athlete Budget');
        }
        
        if (officerCoachManagerBudgetDetails.length > 0) {
            const officerCoachManagerBudgetWs = XLSX.utils.json_to_sheet(officerCoachManagerBudgetDetails);
            XLSX.utils.book_append_sheet(wb, officerCoachManagerBudgetWs, 'Officer Coach-Manager Budget');
        } else {
            const emptyOfficerCoachManagerBudgetWs = XLSX.utils.json_to_sheet([{'Message': 'No officer approved coach/manager budget data available'}]);
            XLSX.utils.book_append_sheet(wb, emptyOfficerCoachManagerBudgetWs, 'Officer Coach-Manager Budget');
        }
        
        XLSX.writeFile(wb, `Proposal_Data_${existingProposal.proposal_id}.xlsx`);
        showToast('Excel file downloaded successfully!', 'success', 'Success');
        
    } catch (error) {
        console.error('Excel export error:', error);
        showToast('Error generating Excel file: ' + error.message, 'error', 'Export Error');
    }
}

// Return proposal function
function returnProposal(step) {
    if (isReadonly) {
        showToast('This proposal is in readonly mode and cannot be modified.', 'warning', 'Readonly Mode');
        return;
    }
    
    const comments = document.getElementById(`step${step}_comments`).value.trim();
    
    if (!comments) {
        showToast('Comments are required to return the proposal.', 'warning', 'Required Field');
        document.getElementById(`step${step}_comments`).focus();
        return;
    }
    
    if (!confirm('Are you sure you want to return this proposal for modification?')) {
        return;
    }
    
    fetch(`/officer/proposals/${existingProposal.id}/return`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            comments: comments,
            step: step
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Proposal returned successfully!', data.toast_type || 'success', data.toast_title || 'Success');
            setTimeout(() => {
                window.location.href = '/officer/proposals/list';
            }, 1500);
        } else {
            showToast(data.message || 'Failed to return proposal', 'error', 'Error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Failed to return proposal. Please try again.', 'error', 'Error');
    });
}

// Generate Officer Budget Only Table for PDF (kept for compatibility)
function generateOfficerBudgetOnlyTable() {
    const officerBudgetDetails = [];
    document.querySelectorAll('#budget_table_body .budget-row').forEach(row => {
        const budgetHeadElement = row.querySelector('td:nth-child(2)');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        if (!budgetHead) return;
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        officerBudgetDetails.push({
            budget_head: budgetHead, total_players: totalPlayers, total_days: totalDays,
            currency: currency, rate_per_day: ratePerDay, total_amount: totalAmount
        });
    });
    
    if (officerBudgetDetails.length === 0) {
        return '<div style="margin: 25px 0; padding: 20px; background: white; border: 1px solid black;"><h3 style="color: #495057; text-align: center;">No Officer Budget Data Available</h3></div><br>';
    }
    
    let html = '<div style="margin: 25px 0; padding: 20px; background: white; border: 1px solid black;">';
    html += '<h3 style="color: #495057; margin: 0 0 20px 0; text-align: center; font-size: 20px; font-weight: bold; border-bottom: 1px solid black; padding-bottom: 10px;">Officer Approved Budget</h3>';
    
    html += '<table style="width: 100%; border-collapse: collapse; border: 2px solid black;">';
    html += '<thead><tr style="background: #007bff; color: white;"><th style="padding: 10px; border: 2px solid black; text-align: center;">S.No</th><th style="padding: 10px; border: 2px solid black;">Budget Head</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Players</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Days</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Currency</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Rate</th><th style="padding: 10px; border: 2px solid black; text-align: center;">Approved Amount</th></tr></thead><tbody>';
    
    let officerTotal = 0;
    officerBudgetDetails.forEach((detail, index) => {
        officerTotal += parseFloat(detail.total_amount);
        html += `<tr>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${index + 1}</td>
            <td style="padding: 8px; border: 2px solid black; color: blue;">${detail.budget_head}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.total_players}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.total_days}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: center; color: blue;">${detail.currency}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: right; color: blue;">Rs ${parseFloat(detail.rate_per_day).toLocaleString('en-IN')}</td>
            <td style="padding: 8px; border: 2px solid black; text-align: right; font-weight: bold; color: blue;">Rs ${parseFloat(detail.total_amount).toLocaleString('en-IN')}</td>
        </tr>`;
    });
    
    html += `<tr style="background: #007bff; color: white;"><td colspan="6" style="padding: 10px; border: 2px solid black; text-align: right; font-weight: bold;">TOTAL APPROVED BUDGET:</td><td style="padding: 10px; border: 2px solid black; text-align: right; font-weight: bold;">Rs ${officerTotal.toLocaleString('en-IN')}</td></tr>`;
    html += '</tbody></table></div><br>';
    return html;
}

// NSF Budget PDF Download
function downloadNSFBudgetPDF() {
    const budgetDetails = existingBudgetDetails;
    let totalAmount = budgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
    
    const htmlContent = `
        <html>
        <head>
            <title>NSF Budget Details - ${existingProposal.proposal_id}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 15px; font-size: 15px; }
                .header { text-align: center; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th, td { border: 1px solid #000; padding: 4px; font-size: 15px; }
                th { background-color: #28a745; color: white; font-size: 15px; }
                .total-row { font-weight: bold; background-color: #28a745; color: white; }
                tr { page-break-inside: avoid; height: 25px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>NSF Budget Details</h2>
                <h3>Proposal ID: ${existingProposal.proposal_id}</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>S.No</th><th>Budget Head</th><th>Players</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    ${budgetDetails.map((item, index) => `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.budget_head || 'N/A'}</td>
                            <td>${item.total_players}</td>
                            <td>${item.total_days}</td>
                            <td>${item.currency}</td>
                            <td>Rs ${parseFloat(item.rate_per_day || 0).toFixed(0)}</td>
                            <td>${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                            <td>Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                        </tr>
                    `).join('')}
                    <tr class="total-row">
                        <td colspan="7">Grand Total:</td>
                        <td>Rs ${totalAmount.toLocaleString('en-IN')}</td>
                    </tr>
                </tbody>
            </table>
        </body>
        </html>
    `;
    
    const opt = {
        margin: [0.2, 0.2, 0.2, 0.2],
        filename: `NSF_Budget_${existingProposal.proposal_id}.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 1, useCORS: true, height: 2000, width: 1400 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: 'avoid-all' }
    };
    
    html2pdf().set(opt).from(htmlContent).save();
}

// Officer Budget PDF Download
function downloadOfficerBudgetPDF() {
    const officerBudgetDetails = [];
    document.querySelectorAll('#budget_table_body .budget-row').forEach(row => {
        const budgetHeadElement = row.querySelector('td:nth-child(2)');
        const budgetHead = budgetHeadElement.textContent.trim() || budgetHeadElement.querySelector('input')?.value || '';
        if (!budgetHead) return;
        
        const totalPlayers = parseFloat(row.querySelector('td:nth-child(3) input').value) || 0;
        const totalDays = parseFloat(row.querySelector('td:nth-child(4) input').value) || 0;
        const currency = row.querySelector('.currency-select').value;
        const ratePerDay = parseFloat(row.querySelector('.rate-input').value) || 0;
        const conversionRate = parseFloat(row.querySelector('.conversion-rate').value) || 1.00;
        const totalText = row.querySelector('.row-total').textContent;
        const totalAmount = parseFloat(totalText.replace(/[^0-9.-]+/g, '')) || 0;
        
        officerBudgetDetails.push({
            budget_head: budgetHead, total_players: totalPlayers, total_days: totalDays,
            currency: currency, rate_per_day: ratePerDay, conversion_rate: conversionRate, total_amount: totalAmount
        });
    });
    
    let totalAmount = officerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
    
    const htmlContent = `
        <html>
        <head>
            <title>Officer Budget Details - ${existingProposal.proposal_id}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 15px; font-size: 15px; }
                .header { text-align: center; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                th, td { border: 1px solid #000; padding: 4px; font-size: 15px; }
                th { background-color: #007bff; color: white; font-size: 15px; }
                .total-row { font-weight: bold; background-color: #007bff; color: white; }
                tr { page-break-inside: avoid; height: 25px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Officer Approved Budget Details</h2>
                <h3>Proposal ID: ${existingProposal.proposal_id}</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>S.No</th><th>Budget Head</th><th>Players</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Approved Amount</th>
                    </tr>
                </thead>
                <tbody>
                    ${officerBudgetDetails.map((item, index) => `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.budget_head || 'N/A'}</td>
                            <td>${item.total_players}</td>
                            <td>${item.total_days}</td>
                            <td>${item.currency}</td>
                            <td>Rs ${parseFloat(item.rate_per_day || 0).toFixed(0)}</td>
                            <td>${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                            <td>Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                        </tr>
                    `).join('')}
                    <tr class="total-row">
                        <td colspan="7">Total Approved Budget:</td>
                        <td>Rs ${totalAmount.toLocaleString('en-IN')}</td>
                    </tr>
                </tbody>
            </table>
        </body>
        </html>
    `;
    
    const opt = {
        margin: [0.2, 0.2, 0.2, 0.2],
        filename: `Officer_Budget_${existingProposal.proposal_id}.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 1, useCORS: true, height: 2000, width: 1400 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: 'avoid-all' }
    };
    
    html2pdf().set(opt).from(htmlContent).save();
}

// Budget Excel Download
function downloadBudgetExcel() {
    if (typeof XLSX === 'undefined') {
        alert('Excel library not loaded. Please refresh the page and try again.');
        return;
    }
    
    const nsfBudgetData = existingBudgetDetails.map((item, index) => ({
        'S.No': index + 1, 'Budget Head': item.budget_head || 'N/A', 'Players': item.total_players || 0,
        'Days': item.total_days || 0, 'Currency': item.currency || 'INR',
        'Rate': parseFloat(item.rate_per_day || 0).toFixed(2),
        'Conversion Rate': parseFloat(item.conversion_rate || 1).toFixed(2),
        'Total Amount': parseFloat(item.total_amount || 0).toFixed(2)
    }));
    
    const wb = XLSX.utils.book_new();
    const nsfWs = XLSX.utils.json_to_sheet(nsfBudgetData);
    XLSX.utils.book_append_sheet(wb, nsfWs, 'NSF Budget');
    XLSX.writeFile(wb, `Budget_Details_${existingProposal.proposal_id}.xlsx`);
}
</script>

<!-- Include the same styles from admin edit page -->
<style>
.stepper-wrapper {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2rem;
}

.stepper-item {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
}

.stepper-item:not(:last-child):before {
    position: absolute;
    content: "";
    border-bottom: 2px solid #ccc;
    width: 100%;
    top: 20px;
    left: 50%;
    z-index: 0;
}

.stepper-item.active:not(:last-child):before,
.stepper-item.completed:not(:last-child):before {
    border-bottom: 2px solid #4facfe;
}

.step-counter {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ccc;
    color: white;
    font-weight: bold;
    margin-bottom: 6px;
}

.stepper-item.active .step-counter {
    background: #4facfe;
}

.stepper-item.completed .step-counter {
    background: #28a745;
}

.step-name {
    font-size: 14px;
    color: #666;
    text-align: center;
}

.stepper-item.active .step-name {
    color: #4facfe;
    font-weight: 600;
}

.step-content {
    display: none;
}

.step-content.active {
    display: block;
}

/* Custom checkbox styling */
.custom-checkbox-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
}

.custom-checkbox-input {
    display: none;
}

.custom-checkbox-label {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    user-select: none;
    font-size: 16px;
    font-weight: 500;
}

.checkbox-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border: 2px solid #dee2e6;
    border-radius: 4px;
    background-color: #fff;
    transition: all 0.2s ease;
    position: relative;
}

.checkbox-icon i {
    color: transparent;
    font-size: 14px;
    transition: color 0.2s ease;
}

.custom-checkbox-input:checked + .custom-checkbox-label .checkbox-icon {
    background-color: #007bff;
    border-color: #007bff;
}

.custom-checkbox-input:checked + .custom-checkbox-label .checkbox-icon i {
    color: white;
}

.custom-checkbox-input:disabled + .custom-checkbox-label {
    opacity: 0.6;
    cursor: not-allowed;
}

.custom-checkbox-input:disabled + .custom-checkbox-label .checkbox-icon {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

.checkbox-text {
    color: #495057;
    line-height: 1.4;
}

/* Budget Table with Fixed Columns Styling */
.budget-table-container {
    position: relative;
    overflow-x: auto;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
}

.budget-combined-table {
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 1400px;
}

.budget-combined-table .fixed-column {
    position: sticky;
    left: 0;
    z-index: 10;
    background: #fff;
    border-right: 2px solid #dee2e6;
}

.budget-combined-table .sno-column {
    width: 60px;
    min-width: 60px;
    text-align: center;
    font-weight: bold;
}

.budget-combined-table .budget-head-column {
    width: 200px;
    min-width: 200px;
    left: 60px;
    font-weight: bold;
}

.budget-combined-table .scrollable-header {
    min-width: 120px;
    text-align: center;
    font-size: 12px;
    padding: 8px 4px;
}

.budget-combined-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;
    border: 1px solid #dee2e6;
    padding: 8px;
    font-weight: 600;
}

.budget-combined-table tbody td {
    border: 1px solid #dee2e6;
    padding: 6px;
    vertical-align: middle;
}

.budget-combined-table .fixed-column.sno-column,
.budget-combined-table .fixed-column.budget-head-column {
    background: #f8f9fa;
    font-weight: bold;
}

.budget-combined-table tbody .fixed-column {
    background: #fff;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}

.budget-combined-table input.form-control-sm {
    font-size: 11px;
    padding: 2px 4px;
    min-width: 80px;
}

.budget-combined-table select.form-select-sm {
    font-size: 11px;
    padding: 2px 4px;
    min-width: 90px;
}

.budget-combined-table .btn-sm {
    padding: 2px 6px;
    font-size: 11px;
}

/* Scrollbar styling for budget tables */
.budget-table-container::-webkit-scrollbar {
    height: 12px;
}

.budget-table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 6px;
}

.budget-table-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 6px;
}

.budget-table-container::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .budget-combined-table .budget-head-column {
        width: 150px;
        min-width: 150px;
    }
    
    .budget-combined-table .scrollable-header {
        min-width: 100px;
        font-size: 10px;
    }
    
    /* Stepper responsive */
    .stepper-wrapper {
        flex-direction: column;
        gap: 10px;
    }
    
    .stepper-item:not(:last-child):before {
        display: none;
    }
    
    .stepper-item {
        flex-direction: row;
        justify-content: flex-start;
        gap: 10px;
    }
    
    .step-counter {
        margin-bottom: 0;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    /* Navigation tabs */
    .nav-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-bottom: 1px solid #dee2e6;
    }
    
    .nav-tabs .nav-link {
        white-space: nowrap;
        font-size: 13px;
        padding: 0.5rem 0.75rem;
    }
    
    /* Table responsive */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .table {
        min-width: 100%;
        font-size: 13px;
    }
    
    .table th,
    .table td {
        padding: 0.5rem;
        white-space: nowrap;
    }
}

@media (max-width: 576px) {
    .container-fluid {
        padding-left: 8px;
        padding-right: 8px;
    }
    
    h1.h3 {
        font-size: 1.1rem;
    }
    
    .btn {
        font-size: 13px;
        padding: 0.4rem 0.6rem;
    }
    
    .form-label {
        font-size: 13px;
    }
    
    .form-control, .form-select {
        font-size: 13px;
    }
    
    .step-name {
        font-size: 11px;
    }
    
    .card-body {
        padding: 0.75rem;
    }
    
    /* Tournament details display tables */
    .table-borderless tr {
        display: flex;
        flex-direction: column;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e9ecef;
    }
    
    .table-borderless th,
    .table-borderless td {
        display: block;
        width: 100% !important;
        padding: 0.25rem 0 !important;
        border: none !important;
    }
    
    .table-borderless th {
        font-weight: bold;
        color: #666;
        font-size: 11px;
    }
    
    .table-borderless td {
        font-size: 13px;
        margin-bottom: 0.25rem;
    }
    
    /* Kit details table - card layout */
    #tournament_details_display .table-bordered tr {
        display: block;
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        padding: 0.5rem;
    }
    
    #tournament_details_display .table-bordered thead {
        display: none;
    }
    
    #tournament_details_display .table-bordered td {
        display: block;
        text-align: right;
        padding: 0.25rem 0;
        border: none !important;
    }
    
    #tournament_details_display .table-bordered td:before {
        content: attr(data-label);
        float: left;
        font-weight: bold;
        color: #666;
    }
    
    /* Stakeholder & Budget Tables - Keep Horizontal Scroll */
    #stakeholderTabContent .table-responsive,
    #budgetTabContent .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        margin: 0 -0.75rem;
        padding: 0 0.75rem;
    }
    
    #stakeholderTabContent .table,
    #budgetTabContent .table {
        min-width: 650px;
        font-size: 11px;
    }
    
    #stakeholderTabContent .table thead th,
    #budgetTabContent .table thead th {
        padding: 0.5rem 0.25rem;
        font-size: 11px;
        white-space: normal;
        line-height: 1.2;
    }
    
    #stakeholderTabContent .table tbody td,
    #budgetTabContent .table tbody td {
        padding: 0.5rem 0.25rem;
        vertical-align: middle;
    }
    
    .table .form-control,
    .table .form-select {
        font-size: 11px;
        padding: 0.25rem 0.4rem;
    }
    
    .table .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 10px;
    }
    
    /* Budget Tables - Horizontal Scroll */
    .budget-table-container {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        margin: 0 -0.75rem;
        padding: 0 0.75rem;
    }
    
    .budget-fixed-table {
        min-width: 800px;
        font-size: 10px;
    }
    
    .budget-fixed-table th,
    .budget-fixed-table td {
        padding: 0.4rem 0.2rem;
        font-size: 10px;
    }
    
    .budget-fixed-table .fixed-column {
        position: static;
        z-index: 1;
        background: white;
    }
    
    .budget-fixed-table .sno-column {
        width: 40px;
        min-width: 40px;
    }
    
    .budget-fixed-table .budget-head-column {
        width: 120px;
        min-width: 120px;
    }
    
    /* Budget Summary Cards */
    .row > [class*="col-md-"] {
        margin-bottom: 0.75rem;
    }
    
    .text-center.p-3 {
        padding: 0.5rem !important;
    }
    
    .text-center.p-3 h6 {
        font-size: 11px;
    }
    
    .text-center.p-3 h4 {
        font-size: 14px;
    }
    
    /* Header responsive - logos centered */
    .d-flex.justify-content-between.align-items-center.mb-4 {
        flex-direction: column !important;
        text-align: center !important;
    }
    
    .d-flex.justify-content-between.align-items-center.mb-4 > div {
        width: 100% !important;
        justify-content: center !important;
        margin-bottom: 1rem;
    }
    
    .d-flex.justify-content-between.align-items-center.mb-4 .btn {
        width: 100%;
        max-width: 200px;
    }
}
</style>
@endsection