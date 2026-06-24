@extends('layouts.federation-admin')
@section('title', 'Add New Proposal')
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
                <h1 class="h3 mb-0" style="color: var(--text-color);">Add New Proposal</h1>
                <p class="mb-0" style="color: var(--text-muted);">Create a new proposal</p>
            </div>
        </div>
        <a href="{{ route('federation-admin.proposals.list') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <!-- Error/Success Messages -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Please fix the following issues:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stepper Form -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <!-- Stepper Navigation -->
                    <div class="stepper-wrapper mb-4">
                        <div class="stepper-item active" id="step-1-indicator" onclick="validateStepNavigation(1)" style="cursor: pointer;">
                            <div class="step-counter">1</div>
                            <div class="step-name">Proposal Head</div>
                        </div>
                        <div class="stepper-item" id="step-2-indicator" onclick="validateStepNavigation(2)" style="cursor: not-allowed;">
                            <div class="step-counter">2</div>
                            <div class="step-name">Tournament Details</div>
                        </div>
                        <div class="stepper-item" id="step-3-indicator" onclick="validateStepNavigation(3)" style="cursor: not-allowed;">
                            <div class="step-counter">3</div>
                            <div class="step-name">Stakeholder Details</div>
                        </div>
                        <div class="stepper-item" id="step-4-indicator" onclick="validateStepNavigation(4)" style="cursor: not-allowed;">
                            <div class="step-counter">4</div>
                            <div class="step-name">Budget</div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form id="proposalForm" action="{{ route('federation-admin.proposals.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <!-- Hidden fields for data submission -->
                        <input type="hidden" name="tournament_id" id="hidden_tournament_id">
                        <input type="hidden" name="stakeholders" id="hidden_stakeholders">
                        <input type="hidden" name="budget_details" id="hidden_budget_details">
                        
                        <!-- Step 1: Proposal Head -->
                        <div class="step-content active" id="step-1">
                            <h5 class="mb-4">Select Proposal Head</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="proposal_head_name" class="form-label">Proposal Head <span class="text-danger">*</span></label>
                                        <select class="form-select" id="proposal_head_name" name="proposal_head_name" required>
                                            <option value="">---Select Proposal Head---</option>
                                            <option value="Foriegn Tournament">Foriegn Tournament</option>
                                            <option value="International competition in india">International competition in india</option>
                                            <option value="National Championship">National Championship</option>
                                            <option value="Coaching Camp">Coaching Camp</option>
                                            <option value="Remuneration to coaches and support staff">Remuneration to coaches and support staff</option>
                                            <option value="Equipment">Equipment</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Step 1 Comments -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Comments</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="step1_comments" class="form-label">Proposal Head Comments</label>
                                        <textarea class="form-control" id="step1_comments" name="step1_comments" rows="3" placeholder="Add comments about proposal head selection..."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary" onclick="nextStep(2)" id="step1NextBtn" disabled>
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 2: Tournament Details -->
                        <div class="step-content" id="step-2">
                            <h5 class="mb-4">Tournament Details</h5>
                            
                            <!-- Tournament Selection -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tournament_select" class="form-label">Select Tournament <span class="text-danger">*</span></label>
                                        <select class="form-select" id="tournament_select">
                                            <option value="">-- Select Existing Tournament --</option>
                                            @foreach($tournaments as $tournament)
                                                <option value="{{ $tournament->id }}">{{ $tournament->name }} ({{ $tournament->unique_id }})</option>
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
                                                @foreach($sports as $sport)
                                                    <option value="{{ $sport }}">{{ ucfirst(str_replace('-', ' ', $sport)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="category" class="form-label">Category</label>
                                            <select class="form-select" id="category" name="category">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $key => $items)
                                                    <option value="{{ $key }}">{{ $key }}</option>
                                                @endforeach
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
                                            <label for="venue" class="form-label">Venue/Stadium Name</label>
                                            <input type="text" class="form-control" id="venue" name="venue" placeholder="Enter venue or stadium name">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="fw-bold text-primary mt-3 mb-3"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Kit & Equipment</label>
                                        <div id="kitContainer">
                                            <div class="kit-item border rounded p-3 mb-2" data-index="0">
                                                <div class="row g-2">
                                                    <div class="col-md-3">
                                                        <input type="text" class="form-control" name="kit_details[0][item]" placeholder="e.g., Jersey, Shoes, Gloves">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control" name="kit_details[0][size]" placeholder="e.g., M, L, 42">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="text" class="form-control" name="kit_details[0][brand]" placeholder="e.g., Nike, Adidas">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="text" class="form-control" name="kit_details[0][notes]" placeholder="Color, condition, or other details">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button" class="btn btn-outline-danger btn-sm remove-kit" style="display:none;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addKit">
                                            <i class="fas fa-plus me-1"></i>Add Kit Item
                                        </button>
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
                            <div id="tournament_details_display" style="display: none;">
                                <div class="card shadow-sm border-0 mt-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0" style="color: var(--text-color);">Selected Tournament Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-sm table-borderless">
                                                    <tr><th width="40%">Tournament Name:</th><td id="display_tournament_name">-</td></tr>
                                                    <tr><th>Tournament Type:</th><td id="display_tournament_type">-</td></tr>
                                                    <tr><th>Edition:</th><td id="display_edition">-</td></tr>
                                                    <tr><th>Year:</th><td id="display_year">-</td></tr>
                                                    <tr><th>Sports:</th><td id="display_sports">-</td></tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-sm table-borderless">
                                                    <tr><th width="40%">Category:</th><td id="display_category">-</td></tr>
                                                    <tr><th>Age Category:</th><td id="display_age_category">-</td></tr>
                                                    <tr><th>Start Date:</th><td id="display_start_date">-</td></tr>
                                                    <tr><th>End Date:</th><td id="display_end_date">-</td></tr>
                                                    <tr><th>Location:</th><td id="display_location">-</td></tr>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Events Section -->
                                        <div class="row mt-3" id="events_section" style="display: none;">
                                            <div class="col-12">
                                                <h6 class="text-primary">Mapped Events:</h6>
                                                <div id="events_list" class="d-flex flex-wrap gap-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tournament Brochure Upload -->
                            <div class="card shadow-sm border-0 mt-3" id="tournament_brochure_section" style="display: none;">
                                <div class="card-header">
                                    <h6 class="mb-0">Tournament Brochure <span class="text-danger">*</span></h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="tournament_brochure" class="form-label">Upload Tournament Brochure <span class="text-danger">*</span></label>
                                                <input type="file" class="form-control" id="tournament_brochure" name="tournament_brochure" accept=".pdf,.jpg,.jpeg,.png" onchange="handleBrochureUpload(this)">
                                                <small class="text-muted">Accepted formats: PDF, JPG, PNG (Max: 5MB) - Required</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="brochure_actions" style="display: none;">
                                            <label class="form-label">Actions</label>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-info" onclick="viewBrochure()">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success" onclick="downloadBrochure()">
                                                    <i class="fas fa-download me-1"></i>Download
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Step 2 Comments -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Comments</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="step2_comments" class="form-label">Tournament Comments</label>
                                        <textarea class="form-control" id="step2_comments" name="step2_comments" rows="3" placeholder="Add comments about tournament details..."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-3">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(1)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="button" class="btn btn-primary" onclick="nextStep(3)" id="step2NextBtn" disabled>
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Stakeholder Details -->
                        <div class="step-content" id="step-3">
                            <h5 class="mb-4">Stakeholder Details</h5>
                            
                            <!-- Tabs Navigation -->
                            <ul class="nav nav-tabs mb-4" id="stakeholderTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="athletes-tab" data-bs-toggle="tab" data-bs-target="#athletes" type="button" role="tab" onclick="markTabVisited('athlete')">
                                        <i class="fas fa-running me-2"></i>Athlete Details
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="coaches-tab" data-bs-toggle="tab" data-bs-target="#coaches" type="button" role="tab" onclick="markTabVisited('coach')">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>Coach Details
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="managers-tab" data-bs-toggle="tab" data-bs-target="#managers" type="button" role="tab" onclick="markTabVisited('manager')">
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
                                                            <th>
                                                                Unique ID
                                                                <div class="input-group input-group-sm mt-2">
                                                                    <input type="text" class="form-control form-control-sm" id="athlete_search" placeholder="Search by Unique ID" onkeypress="searchStakeholder(event, 'athlete')">
                                                                    <button class="btn btn-sm btn-primary" type="button" onclick="manualSearch('athlete')" title="Click to search">
                                                                        <i class="fas fa-search"></i>
                                                                    </button>
                                                                </div>
                                                            </th>
                                                            <th>Name</th>
                                                            <th>Scheme</th>
                                                            <th>
                                                                Action
                                                                <button type="button" class="btn btn-sm btn-success mt-2 w-100" onclick="showAddMoreMessage('athlete')">
                                                                    <i class="fas fa-plus me-1"></i>Add More
                                                                </button>
                                                            </th>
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
                                                            <th>
                                                                Unique ID
                                                                <div class="input-group input-group-sm mt-2">
                                                                    <input type="text" class="form-control form-control-sm" id="coach_search" placeholder="Search by Unique ID" onkeypress="searchStakeholder(event, 'coach')">
                                                                    <button class="btn btn-sm btn-primary" type="button" onclick="manualSearch('coach')" title="Click to search">
                                                                        <i class="fas fa-search"></i>
                                                                    </button>
                                                                </div>
                                                            </th>
                                                            <th>Name</th>
                                                            <th>Scheme</th>
                                                            <th>
                                                                Action
                                                                <button type="button" class="btn btn-sm btn-success mt-2 w-100" onclick="showAddMoreMessage('coach')">
                                                                    <i class="fas fa-plus me-1"></i>Add More
                                                                </button>
                                                            </th>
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
                                                            <th>
                                                                Unique ID
                                                                <div class="input-group input-group-sm mt-2">
                                                                    <input type="text" class="form-control form-control-sm" id="manager_search" placeholder="Search by Unique ID" onkeypress="searchStakeholder(event, 'manager')">
                                                                    <button class="btn btn-sm btn-primary" type="button" onclick="manualSearch('manager')" title="Click to search">
                                                                        <i class="fas fa-search"></i>
                                                                    </button>
                                                                </div>
                                                            </th>
                                                            <th>Name</th>
                                                            <th>Scheme</th>
                                                            <th>
                                                                Action
                                                                <button type="button" class="btn btn-sm btn-success mt-2 w-100" onclick="showAddMoreMessage('manager')">
                                                                    <i class="fas fa-plus me-1"></i>Add More
                                                                </button>
                                                            </th>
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
                            
                            <!-- Step 3 Comments -->
                            <div class="card shadow-sm border-0 mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Comments</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="step3_comments" class="form-label">Stakeholder Comments</label>
                                        <textarea class="form-control" id="step3_comments" name="step3_comments" rows="3" placeholder="Add comments about stakeholder selection..."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="button" class="btn btn-primary" onclick="validateAndNextStep(4)" id="step3NextBtn">
                                    Next <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Stakeholder Details Modal -->
                        <div class="modal fade" id="stakeholderModal" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <h5 class="modal-title text-white">Stakeholder Details</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body" id="stakeholderDetailsBody">
                                        <div class="text-center">
                                            <i class="fas fa-spinner fa-spin fa-2x"></i>
                                            <p class="mt-2">Loading...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Budget -->
                        <div class="step-content" id="step-4">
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
                                    <div class="card shadow-sm border-0 mb-4">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fas fa-running me-2"></i>Athlete Budget Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover" id="athlete_budget_table">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Budget Head</th>
                                                            <th>Total No of Players</th>
                                                            <th>Total No of Days</th>
                                                            <th>Currency</th>
                                                            <th>Rate (per day)</th>
                                                            <th>Currency Conversion Rate</th>
                                                            <th>Total Amount (₹)</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="athlete_budget_table_body">
                                                        <tr>
                                                            <td colspan="9" class="text-center text-muted">Athlete budget details will be generated based on selected athletes</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="table-info">
                                                            <th colspan="8" class="text-end">Athlete Total:</th>
                                                            <th id="athlete_total">₹ 0.00</th>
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
                                
                                <!-- Coach/Manager Budget Tab -->
                                <div class="tab-pane fade" id="coach-manager-budget" role="tabpanel">
                                    <div class="card shadow-sm border-0 mb-4">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0"><i class="fas fa-users me-2"></i>Coach/Manager Budget Details</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover" id="coach_manager_budget_table">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Budget Head</th>
                                                            <th>Total No of Coach/Manager</th>
                                                            <th>Total No of Days</th>
                                                            <th>Currency</th>
                                                            <th>Rate (per day)</th>
                                                            <th>Currency Conversion Rate</th>
                                                            <th>Total Amount (₹)</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="coach_manager_budget_table_body">
                                                        <tr>
                                                            <td colspan="9" class="text-center text-muted">Coach/Manager budget details will be generated based on selected coaches and managers</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="table-info">
                                                            <th colspan="8" class="text-end">Coach/Manager Total:</th>
                                                            <th id="coach_manager_total">₹ 0.00</th>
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
                                                <h4 id="athlete_summary_total" class="text-primary">₹ 0.00</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded">
                                                <h6 class="text-success">Coach/Manager Budget</h6>
                                                <h4 id="coach_manager_summary_total" class="text-success">₹ 0.00</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded bg-light">
                                                <h6 class="text-dark">Grand Total</h6>
                                                <h4 id="grand_total" class="text-dark">₹ 0.00</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="proposed_budget" class="form-label">Proposed Budget (₹) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="proposed_budget" name="proposed_budget" step="0.01" required readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="budget_comments" class="form-label">Comments <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="budget_comments" name="budget_comments" rows="3" placeholder="Add comments about the budget..." required></textarea>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="status" value="pending">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                                    <i class="fas fa-arrow-left me-2"></i>Previous
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check me-2"></i>Submit Proposal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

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

/* Custom Checkbox Styling */
.custom-checkbox-wrapper {
    position: relative;
}

.custom-checkbox-input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.custom-checkbox-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 12px 16px;
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    transition: all 0.3s ease;
    user-select: none;
}

.custom-checkbox-label:hover {
    background: #e9ecef;
    border-color: #4facfe;
}

.custom-checkbox-input:disabled + .custom-checkbox-label {
    opacity: 0.5;
    cursor: not-allowed;
}

.custom-checkbox-input:disabled + .custom-checkbox-label:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
}

.checkbox-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border: 2px solid #6c757d;
    border-radius: 4px;
    margin-right: 12px;
    background: white;
    transition: all 0.3s ease;
}

.checkbox-icon i {
    color: white;
    font-size: 12px;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.custom-checkbox-input:checked + .custom-checkbox-label .checkbox-icon {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border-color: #4facfe;
}

.custom-checkbox-input:checked + .custom-checkbox-label .checkbox-icon i {
    opacity: 1;
}

.custom-checkbox-input:checked + .custom-checkbox-label {
    background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(0, 242, 254, 0.1) 100%);
    border-color: #4facfe;
}

.checkbox-text {
    font-weight: 500;
    color: #495057;
}

.nav-tabs .nav-link {
    color: #495057;
    font-weight: 500;
}

.nav-tabs .nav-link.active {
    color: #667eea;
    font-weight: 600;
}

.visited-indicator {
    font-size: 10px;
    padding: 2px 4px;
}

.stepper-item.disabled {
    opacity: 0.5;
    pointer-events: none;
}

.stepper-item.disabled .step-counter {
    background: #ccc !important;
}

.stepper-item.disabled .step-name {
    color: #ccc !important;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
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
    
    /* Kit Details Section */
    .kit-item .col-md-3,
    .kit-item .col-md-2,
    .kit-item .col-md-4,
    .kit-item .col-md-1 {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .kit-item .btn {
        width: 100%;
    }
    
    /* Table Responsive - Horizontal Scroll */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .table {
        min-width: 700px;
        font-size: 13px;
    }
    
    .table th,
    .table td {
        padding: 0.5rem;
        white-space: nowrap;
    }
    
    .table .input-group {
        min-width: 180px;
    }
    
    .table .form-control,
    .table .form-select {
        font-size: 12px;
    }
    
    .table .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 11px;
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
    
    /* Tournament Details Display Tables */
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
    
    /* Kit Details Section */
    .kit-item {
        padding: 0.75rem !important;
        margin-bottom: 0.75rem !important;
    }
    
    .kit-item input {
        font-size: 12px;
        padding: 0.4rem;
    }
    
    /* Kit Details Display Table */
    .kit-details-display .table {
        font-size: 11px;
    }
    
    .kit-details-display .table thead {
        display: none;
    }
    
    .kit-details-display .table tbody {
        display: block;
    }
    
    .kit-details-display .table tr {
        display: block;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        margin-bottom: 0.75rem;
        padding: 0.5rem;
        background: #fff;
    }
    
    .kit-details-display .table td {
        display: block;
        padding: 0.375rem 0 !important;
        border: none !important;
        border-bottom: 1px solid #f0f0f0 !important;
    }
    
    .kit-details-display .table td:last-child {
        border-bottom: none !important;
    }
    
    .kit-details-display .table td:before {
        content: attr(data-label);
        font-weight: bold;
        display: inline-block;
        margin-right: 0.5rem;
        color: #666;
        min-width: 60px;
    }
    
    /* Stakeholder & Budget Tables - Keep Horizontal Scroll */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        margin: 0 -0.75rem;
        padding: 0 0.75rem;
    }
    
    .table {
        min-width: 100%;
        font-size: 11px;
    }
    
    .table thead th {
        padding: 0.5rem 0.25rem;
        font-size: 11px;
        white-space: normal;
        line-height: 1.2;
    }
    
    .table tbody td {
        padding: 0.5rem 0.25rem;
        vertical-align: middle;
    }
    
    .table .input-group {
        min-width: 150px;
    }
    
    .table .input-group .form-control {
        font-size: 11px;
        padding: 0.25rem 0.4rem;
    }
    
    .table .input-group .btn {
        padding: 0.25rem 0.4rem;
        font-size: 10px;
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
    
    .table .btn-success {
        font-size: 10px;
        padding: 0.3rem 0.5rem;
    }
    
    /* Budget Summary Cards */
    .row > [class*="col-md-"] {
        margin-bottom: 0.75rem;
    }
    
    .text-center.p-3 {
        padding: 0.75rem !important;
    }
    
    .text-center.p-3 h6 {
        font-size: 12px;
    }
    
    .text-center.p-3 h4 {
        font-size: 16px;
    }
}
</style>

<script>
let selectedTournamentId = null;
let tournamentData = null;
let uploadedBrochure = null;

// Categories data from server
const categoriesData = @json($categories);

// Indian states and cities
const indianStates = {
    'India': ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Delhi', 'Jammu & Kashmir', 'Ladakh', 'Chandigarh', 'Dadra & Nagar Haveli', 'Daman & Diu', 'Lakshadweep', 'Puducherry', 'Andaman & Nicobar Islands']
};

const stateCities = {
    'Bihar': ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Arrah', 'Begusarai', 'Katihar', 'Munger', 'Chhapra', 'Saharsa', 'Sasaram', 'Hajipur', 'Dehri', 'Siwan', 'Motihari', 'Nawada', 'Bagaha', 'Buxar', 'Kishanganj', 'Sitamarhi', 'Jamalpur', 'Jehanabad', 'Aurangabad'],
    'Delhi': ['New Delhi', 'Central Delhi', 'North Delhi', 'South Delhi', 'East Delhi', 'West Delhi', 'North East Delhi', 'North West Delhi', 'South East Delhi', 'South West Delhi', 'Shahdara'],
    'Maharashtra': ['Mumbai', 'Pune', 'Nagpur', 'Thane', 'Nashik', 'Aurangabad', 'Solapur', 'Kolhapur', 'Amravati', 'Nanded']
};

// Enable next button when proposal head is selected
document.getElementById('proposal_head_name').addEventListener('change', function() {
    const isSelected = this.value !== '';
    document.getElementById('step1NextBtn').disabled = !isSelected;
    stepCompleted[1] = isSelected;
    updateStepperAccess();
});

// Tournament selection handler
document.getElementById('tournament_select').addEventListener('change', function() {
    const tournamentId = this.value;
    
    if (!tournamentId) {
        clearTournamentFields();
        document.getElementById('step2NextBtn').disabled = true;
        stepCompleted[2] = false;
        updateStepperAccess();
        document.getElementById('tournament_brochure_section').style.display = 'none';
        return;
    }
    
    selectedTournamentId = tournamentId;
    // Don't enable next button yet - wait for brochure upload
    document.getElementById('step2NextBtn').disabled = true;
    stepCompleted[2] = false;
    updateStepperAccess();
    
    // Show tournament brochure section and make it required
    const brochureSection = document.getElementById('tournament_brochure_section');
    const brochureInput = document.getElementById('tournament_brochure');
    brochureSection.style.display = 'block';
    brochureInput.required = true;
    
    // Fetch tournament details
    fetch(`/federation-admin/proposals/tournament/${tournamentId}`, {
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
        
        // Fetch and display events for this tournament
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
    
    console.log('Checkbox changed:', isChecked);
    console.log('Tournament data:', tournamentData);
    
    if (isChecked && tournamentData) {
        // Show form first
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
            document.getElementById('venue').value = tournamentData.venue || '';
            
            // Format dates properly
            console.log('Raw start_date:', tournamentData.start_date);
            console.log('Raw end_date:', tournamentData.end_date);
            
            // Handle start_date
            let startDateValue = '';
            if (tournamentData.start_date) {
                let startDate = tournamentData.start_date;
                if (typeof startDate === 'object' && startDate.date) {
                    startDateValue = startDate.date.split(' ')[0];
                } else if (typeof startDate === 'string') {
                    startDateValue = startDate.split(' ')[0].split('T')[0];
                }
            }
            console.log('Setting start_date to:', startDateValue);
            if (startDateValue) {
                document.getElementById('start_date').value = startDateValue;
            }
            
            // Handle end_date
            let endDateValue = '';
            if (tournamentData.end_date) {
                let endDate = tournamentData.end_date;
                if (typeof endDate === 'object' && endDate.date) {
                    endDateValue = endDate.date.split(' ')[0];
                } else if (typeof endDate === 'string') {
                    endDateValue = endDate.split(' ')[0].split('T')[0];
                }
            }
            console.log('Setting end_date to:', endDateValue);
            if (endDateValue) {
                document.getElementById('end_date').value = endDateValue;
            }
            
            document.getElementById('country').value = tournamentData.country || '';
            
            console.log('Basic fields populated');
            
            // Trigger category change to populate age categories
            if (tournamentData.category) {
                console.log('Populating age categories:', tournamentData.age_category);
                populateAgeCategories(tournamentData.category, tournamentData.age_category);
            }
            
            // Trigger country change to populate states
            if (tournamentData.country) {
                console.log('Populating states and cities');
                populateStates(tournamentData.country, tournamentData.state);
            }
            
            // Populate kit details if available
            if (tournamentData.kit_details && Array.isArray(tournamentData.kit_details)) {
                populateKitDetails(tournamentData.kit_details);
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
    
    if (category && categoriesData[category]) {
        ageCategorySelect.disabled = false;
        const selected = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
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
        
        // If state was selected, populate cities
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

// Save tournament changes
document.getElementById('save_tournament_btn').addEventListener('click', function() {
    if (!selectedTournamentId) {
        showToast('No tournament selected', 'warning', 'Selection Required');
        return;
    }
    
    console.log('Saving tournament ID:', selectedTournamentId);
    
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
        city: document.getElementById('city').value,
        venue: document.getElementById('venue').value,
        kit_details: collectKitDetails()
    };
    
    console.log('Sending data:', formData);
    
    fetch(`/federation-admin/tournaments/${selectedTournamentId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response:', data);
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
    if (data.venue) {
        const venueRow = document.createElement('tr');
        venueRow.innerHTML = `<th width="40%">Venue:</th><td>${data.venue}</td>`;
        document.querySelector('#display_location').closest('tr').after(venueRow);
    }
    
    // Display kit details if available
    if (data.kit_details && data.kit_details.length > 0) {
        displayKitDetails(data.kit_details);
    }
    
    // Show the display div
    displayDiv.style.display = 'block';
}

function fetchTournamentEvents(tournamentId) {
    fetch(`/federation-admin/tournaments/${tournamentId}/get-events`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        displayTournamentEvents(data.events || []);
    })
    .catch(error => {
        console.error('Error fetching events:', error);
        displayTournamentEvents([]);
    });
}

function displayTournamentEvents(events) {
    const eventsSection = document.getElementById('events_section');
    const eventsList = document.getElementById('events_list');
    
    if (!events || events.length === 0) {
        eventsSection.style.display = 'none';
        return;
    }
    
    eventsList.innerHTML = '';
    events.forEach(event => {
        const eventBadge = document.createElement('span');
        eventBadge.className = 'badge bg-primary';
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
    document.getElementById('venue').value = '';
    document.getElementById('kitContainer').innerHTML = `
        <div class="kit-item border rounded p-3 mb-2" data-index="0">
            <div class="row g-2">
                <div class="col-md-3"><input type="text" class="form-control" name="kit_details[0][item]" placeholder="e.g., Jersey, Shoes, Gloves"></div>
                <div class="col-md-2"><input type="text" class="form-control" name="kit_details[0][size]" placeholder="e.g., M, L, 42"></div>
                <div class="col-md-2"><input type="text" class="form-control" name="kit_details[0][brand]" placeholder="e.g., Nike, Adidas"></div>
                <div class="col-md-4"><input type="text" class="form-control" name="kit_details[0][notes]" placeholder="Color, condition, or other details"></div>
                <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-kit" style="display:none;"><i class="fas fa-trash"></i></button></div>
            </div>
        </div>
    `;
    kitIndex = 1;
    document.getElementById('enable_edit').checked = false;
    document.getElementById('enable_edit').disabled = true;
    document.getElementById('tournament_details_form').style.display = 'none';
    document.getElementById('tournament_details_display').style.display = 'none';
    
    // Hide brochure section and remove required
    const brochureSection = document.getElementById('tournament_brochure_section');
    const brochureInput = document.getElementById('tournament_brochure');
    brochureSection.style.display = 'none';
    brochureInput.required = false;
    brochureInput.value = '';
    
    document.getElementById('events_section').style.display = 'none';
    selectedTournamentId = null;
    tournamentData = null;
}

// Kit management functions
let kitIndex = 1;

document.getElementById('addKit').addEventListener('click', function() {
    const container = document.getElementById('kitContainer');
    const newItem = document.createElement('div');
    newItem.className = 'kit-item border rounded p-3 mb-2';
    newItem.setAttribute('data-index', kitIndex);
    newItem.innerHTML = `
        <div class="row g-2">
            <div class="col-md-3"><input type="text" class="form-control" name="kit_details[${kitIndex}][item]" placeholder="e.g., Jersey, Shoes, Gloves"></div>
            <div class="col-md-2"><input type="text" class="form-control" name="kit_details[${kitIndex}][size]" placeholder="e.g., M, L, 42"></div>
            <div class="col-md-2"><input type="text" class="form-control" name="kit_details[${kitIndex}][brand]" placeholder="e.g., Nike, Adidas"></div>
            <div class="col-md-4"><input type="text" class="form-control" name="kit_details[${kitIndex}][notes]" placeholder="Color, condition, or other details"></div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-kit"><i class="fas fa-trash"></i></button></div>
        </div>
    `;
    container.appendChild(newItem);
    kitIndex++;
    updateRemoveKitButtons();
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-kit')) {
        e.target.closest('.kit-item').remove();
        updateRemoveKitButtons();
    }
});

function updateRemoveKitButtons() {
    const kitItems = document.querySelectorAll('.kit-item');
    kitItems.forEach((item, index) => {
        const removeBtn = item.querySelector('.remove-kit');
        if (kitItems.length > 1) {
            removeBtn.style.display = 'inline-block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

function populateKitDetails(kitDetails) {
    const container = document.getElementById('kitContainer');
    container.innerHTML = '';
    
    if (!kitDetails || kitDetails.length === 0) {
        kitDetails = [[]];
    }
    
    kitDetails.forEach((kit, index) => {
        const newItem = document.createElement('div');
        newItem.className = 'kit-item border rounded p-3 mb-2';
        newItem.setAttribute('data-index', index);
        newItem.innerHTML = `
            <div class="row g-2">
                <div class="col-md-3"><input type="text" class="form-control" name="kit_details[${index}][item]" value="${kit.item || ''}" placeholder="e.g., Jersey, Shoes, Gloves"></div>
                <div class="col-md-2"><input type="text" class="form-control" name="kit_details[${index}][size]" value="${kit.size || ''}" placeholder="e.g., M, L, 42"></div>
                <div class="col-md-2"><input type="text" class="form-control" name="kit_details[${index}][brand]" value="${kit.brand || ''}" placeholder="e.g., Nike, Adidas"></div>
                <div class="col-md-4"><input type="text" class="form-control" name="kit_details[${index}][notes]" value="${kit.notes || ''}" placeholder="Color, condition, or other details"></div>
                <div class="col-md-1"><button type="button" class="btn btn-outline-danger btn-sm remove-kit" ${index === 0 ? 'style="display:none;"' : ''}><i class="fas fa-trash"></i></button></div>
            </div>
        `;
        container.appendChild(newItem);
    });
    
    kitIndex = kitDetails.length;
    updateRemoveKitButtons();
}

function collectKitDetails() {
    const kitItems = document.querySelectorAll('.kit-item');
    const kitDetails = [];
    
    kitItems.forEach(item => {
        const index = item.getAttribute('data-index');
        const itemValue = item.querySelector(`input[name="kit_details[${index}][item]"]`)?.value || '';
        const sizeValue = item.querySelector(`input[name="kit_details[${index}][size]"]`)?.value || '';
        const brandValue = item.querySelector(`input[name="kit_details[${index}][brand]"]`)?.value || '';
        const notesValue = item.querySelector(`input[name="kit_details[${index}][notes]"]`)?.value || '';
        
        if (itemValue || sizeValue || brandValue || notesValue) {
            kitDetails.push({
                item: itemValue,
                size: sizeValue,
                brand: brandValue,
                notes: notesValue
            });
        }
    });
    
    return kitDetails;
}

function displayKitDetails(kitDetails) {
    const displayDiv = document.getElementById('tournament_details_display');
    const cardBody = displayDiv.querySelector('.card-body');
    
    // Remove existing kit details display if any
    const existingKitDisplay = cardBody.querySelector('.kit-details-display');
    if (existingKitDisplay) {
        existingKitDisplay.remove();
    }
    
    if (!kitDetails || kitDetails.length === 0) return;
    
    const kitDisplayDiv = document.createElement('div');
    kitDisplayDiv.className = 'kit-details-display mt-3';
    kitDisplayDiv.innerHTML = `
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
                <tbody>
                    ${kitDetails.map(kit => `
                        <tr>
                            <td data-label="Item">${kit.item || '-'}</td>
                            <td data-label="Size">${kit.size || '-'}</td>
                            <td data-label="Brand">${kit.brand || '-'}</td>
                            <td data-label="Notes">${kit.notes || '-'}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
    
    cardBody.appendChild(kitDisplayDiv);
}

// Initialize form styles on page load
document.addEventListener('DOMContentLoaded', function() {
    const formSection = document.getElementById('tournament_details_form');
    if (formSection) {
        formSection.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        formSection.style.opacity = '0';
        formSection.style.transform = 'translateY(-10px)';
    }
    
    // Mark athlete tab as visited by default since it's active
    markTabVisited('athlete');
    
    // Form submission handler with validation
    document.getElementById('proposalForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate required fields
        const proposalHead = document.getElementById('proposal_head_name').value;
        if (!proposalHead) {
            showToast('Please select a proposal head', 'error', 'Validation Error');
            goToStep(1);
            return false;
        }
        
        if (!selectedTournamentId || !tournamentData) {
            showToast('Please select a tournament in Step 2', 'warning', 'Tournament Required');
            goToStep(2);
            return false;
        }
        
        // Validate brochure upload
        const brochureInput = document.getElementById('tournament_brochure');
        if (brochureInput.required && !brochureInput.files[0]) {
            showToast('Please upload a tournament brochure', 'error', 'Validation Error');
            goToStep(2);
            return false;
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
        
        console.log('Stakeholders:', stakeholdersArray);
        
        // Collect budget details from both sections
        const budgetDetailsArray = [];
        
        // Collect athlete budget details
        document.querySelectorAll('.athlete-budget-row').forEach((row, index) => {
            const budgetHeadElement = row.querySelector('td:nth-child(2)');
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
            const budgetHeadElement = row.querySelector('td:nth-child(2)');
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
        
        console.log('Budget Details:', budgetDetailsArray);
        
        if (budgetDetailsArray.length === 0) {
            showToast('Budget details are missing. Please add budget details in Step 4.', 'warning', 'Budget Required');
            goToStep(4);
            return false;
        }
        
        // Validate proposed budget
        const proposedBudget = document.getElementById('proposed_budget').value;
        if (!proposedBudget || parseFloat(proposedBudget) <= 0) {
            showToast('Please enter a valid proposed budget', 'error', 'Validation Error');
            goToStep(4);
            return false;
        }
        
        // Validate budget comments
        const budgetComments = document.getElementById('budget_comments').value.trim();
        if (!budgetComments) {
            showToast('Please add budget comments', 'error', 'Validation Error');
            goToStep(4);
            return false;
        }
        
        // Populate hidden fields - only tournament_id, stakeholders, and budget_details
        document.getElementById('hidden_tournament_id').value = selectedTournamentId || '';
        document.getElementById('hidden_stakeholders').value = JSON.stringify(stakeholdersArray);
        document.getElementById('hidden_budget_details').value = JSON.stringify(budgetDetailsArray);
        
        // Add tournament data fields if available
        if (tournamentData) {
            // Add sport
            if (tournamentData.sports) {
                const sportInput = document.createElement('input');
                sportInput.type = 'hidden';
                sportInput.name = 'sport';
                sportInput.value = tournamentData.sports;
                this.appendChild(sportInput);
            }
            
            // Add tournament name
            if (tournamentData.name) {
                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = 'tournament_name';
                nameInput.value = tournamentData.name;
                this.appendChild(nameInput);
            }
            
            // Add category
            if (tournamentData.category) {
                const categoryInput = document.createElement('input');
                categoryInput.type = 'hidden';
                categoryInput.name = 'category';
                categoryInput.value = tournamentData.category;
                this.appendChild(categoryInput);
            }
            
            // Add dates
            if (tournamentData.start_date) {
                let startDateValue = '';
                if (typeof tournamentData.start_date === 'object' && tournamentData.start_date.date) {
                    startDateValue = tournamentData.start_date.date.split(' ')[0];
                } else if (typeof tournamentData.start_date === 'string') {
                    startDateValue = tournamentData.start_date.split(' ')[0].split('T')[0];
                }
                if (startDateValue) {
                    const startDateInput = document.createElement('input');
                    startDateInput.type = 'hidden';
                    startDateInput.name = 'start_date';
                    startDateInput.value = startDateValue;
                    this.appendChild(startDateInput);
                }
            }
            
            if (tournamentData.end_date) {
                let endDateValue = '';
                if (typeof tournamentData.end_date === 'object' && tournamentData.end_date.date) {
                    endDateValue = tournamentData.end_date.date.split(' ')[0];
                } else if (typeof tournamentData.end_date === 'string') {
                    endDateValue = tournamentData.end_date.split(' ')[0].split('T')[0];
                }
                if (endDateValue) {
                    const endDateInput = document.createElement('input');
                    endDateInput.type = 'hidden';
                    endDateInput.name = 'end_date';
                    endDateInput.value = endDateValue;
                    this.appendChild(endDateInput);
                }
            }
        }
        
        console.log('=== HIDDEN FIELDS POPULATED ===');
        console.log('proposal_head_name:', document.getElementById('proposal_head_name').value);
        console.log('hidden_tournament_id:', document.getElementById('hidden_tournament_id').value);
        console.log('proposed_budget:', document.getElementById('proposed_budget').value);
        console.log('hidden_stakeholders:', document.getElementById('hidden_stakeholders').value);
        console.log('hidden_budget_details:', document.getElementById('hidden_budget_details').value);
        
        // Validate all required fields are filled
        const requiredFields = [
            { id: 'proposal_head_name', name: 'Proposal Head' },
            { id: 'hidden_tournament_id', name: 'Tournament ID' },
            { id: 'proposed_budget', name: 'Proposed Budget' },
            { id: 'hidden_stakeholders', name: 'Stakeholders' },
            { id: 'hidden_budget_details', name: 'Budget Details' }
        ];
        
        let missingFields = [];
        requiredFields.forEach(field => {
            const value = document.getElementById(field.id).value;
            if (!value || value.trim() === '') {
                missingFields.push(field.name);
            }
        });
        
        if (missingFields.length > 0) {
            console.error('Missing required fields:', missingFields);
            showToast('Missing required fields: ' + missingFields.join(', '), 'error', 'Validation Error');
            return false;
        }
        
        console.log('=== ALL VALIDATIONS PASSED - SUBMITTING FORM ===');
        
        // Submit form using native submit (bypasses event listener)
        HTMLFormElement.prototype.submit.call(this);
    });
});

// Selected stakeholders storage
const selectedStakeholders = {
    athlete: [],
    coach: [],
    manager: []
};

// Track visited stakeholder tabs
const visitedTabs = {
    athlete: false,
    coach: false,
    manager: false
};

// Track step completion
const stepCompleted = {
    1: false,
    2: false,
    3: false,
    4: false
};

// Map frontend type to backend type
function getBackendType(type) {
    return type === 'manager' ? 'manager' : type;
}

// Update stakeholder table
function updateStakeholderTable(type) {
    const tableBody = document.getElementById(`${type}_table_body`);
    const selected = selectedStakeholders[type];
    
    if (selected.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No ' + type + 's selected</td></tr>';
        return;
    }
    
    tableBody.innerHTML = '';
    selected.forEach((item, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td data-label="S.No">${index + 1}</td>
            <td data-label="Unique ID"><strong>${item.unique_id || 'N/A'}</strong></td>
            <td data-label="Name">${item.name || 'N/A'}</td>
            <td data-label="Scheme">
                <select class="form-select form-select-sm" onchange="updateStakeholderScheme('${type}', ${item.id}, this.value)">
                    <option value="cost_to_government" ${(item.scheme || 'cost_to_government') === 'cost_to_government' ? 'selected' : ''}>Cost to Government</option>
                    <option value="no_cost_to_government" ${(item.scheme || 'cost_to_government') === 'no_cost_to_government' ? 'selected' : ''}>No Cost to Government</option>
                </select>
            </td>
            <td data-label="Action">
                <button type="button" class="btn btn-sm btn-info me-1" onclick="previewStakeholder(${item.id})" title="Preview Details">
                    <i class="fas fa-eye"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeStakeholder('${type}', ${item.id})" title="Remove">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

// Remove stakeholder from selection
function removeStakeholder(type, id) {
    const index = selectedStakeholders[type].findIndex(s => s.id === id);
    if (index > -1) {
        selectedStakeholders[type].splice(index, 1);
        updateStakeholderTable(type);
    }
}

// Preview stakeholder details
function previewStakeholder(id) {
    const modal = new bootstrap.Modal(document.getElementById('stakeholderModal'));
    const modalBody = document.getElementById('stakeholderDetailsBody');
    
    modalBody.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><p class="mt-2">Loading...</p></div>';
    modal.show();
    
    fetch(`/federation-admin/proposals/stakeholder/${id}/details`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        modalBody.innerHTML = `
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    ${data.photo ? `<img src="${data.photo}" class="img-fluid rounded" style="max-height: 200px;">` : '<div class="bg-light p-5 rounded"><i class="fas fa-user fa-5x text-muted"></i></div>'}
                </div>
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tr><th width="40%">Unique ID</th><td><strong>${data.unique_id}</strong></td></tr>
                        <tr><th>Name</th><td>${data.name}</td></tr>
                        <tr><th>Email</th><td>${data.email}</td></tr>
                        <tr><th>Phone</th><td>${data.phone}</td></tr>
                        <tr><th>Date of Birth</th><td>${data.dob}</td></tr>
                        <tr><th>Age</th><td>${data.age}</td></tr>
                        <tr><th>Gender</th><td>${data.gender}</td></tr>
                        <tr><th>Blood Group</th><td>${data.blood_group}</td></tr>
                        <tr><th>Father Name</th><td>${data.father_name}</td></tr>
                        <tr><th>State</th><td>${data.state}</td></tr>
                        <tr><th>Role</th><td><span class="badge bg-primary">${data.user_role}</span></td></tr>
                        <tr><th>Status</th><td><span class="badge bg-success">${data.status}</span></td></tr>
                    </table>
                </div>
            </div>
            ${data.bio !== 'N/A' ? `<div class="mt-3"><h6>Bio:</h6><p>${data.bio}</p></div>` : ''}
        `;
    })
    .catch(error => {
        console.error('Error:', error);
        modalBody.innerHTML = '<div class="alert alert-danger">Failed to load details</div>';
    });
}


function nextStep(step) {
    // Validate brochure upload when moving from step 2 to step 3
    if (step === 3) {
        const brochureInput = document.getElementById('tournament_brochure');
        if (!brochureInput.files[0]) {
            showToast('Please upload tournament brochure before proceeding', 'error', 'Brochure Required');
            return false;
        }
    }
    
    // Hide current step
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.stepper-item').forEach(el => el.classList.remove('active'));
    
    // Show next step
    document.getElementById('step-' + step).classList.add('active');
    document.getElementById('step-' + step + '-indicator').classList.add('active');
    
    // Mark previous steps as completed
    for (let i = 1; i < step; i++) {
        document.getElementById('step-' + i + '-indicator').classList.add('completed');
    }
    
    // If moving to step 4, generate budget tables
    if (step === 4) {
        generateBudgetTable();
    }
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function prevStep(step) {
    // Hide current step
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.stepper-item').forEach(el => el.classList.remove('active'));
    
    // Show previous step
    document.getElementById('step-' + step).classList.add('active');
    document.getElementById('step-' + step + '-indicator').classList.add('active');
    
    // Mark previous steps as completed
    for (let i = 1; i < step; i++) {
        document.getElementById('step-' + i + '-indicator').classList.add('completed');
    }
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Generate budget tables based on selected stakeholders
function generateBudgetTable() {
    const proposalHead = document.getElementById('proposal_head_name').value;
    
    // Calculate counts
    const totalAthletes = selectedStakeholders.athlete.length;
    const totalCoaches = selectedStakeholders.coach.length;
    const totalManagers = selectedStakeholders.manager.length;
    const totalCoachesManagers = totalCoaches + totalManagers;
    
    // Update count badges
    document.getElementById('athlete-count').textContent = totalAthletes;
    document.getElementById('coach-manager-count').textContent = totalCoachesManagers;
    
    // Calculate tournament days
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    let totalDays = 1;
    
    if (startDate && endDate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        totalDays = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
    }
    
    // Predefined budget heads
    const budgetHeads = [
        'Lodging-(Single)',
        'Insurance',
        'Boarding/Diet',
        'Additional Diet',
        'Travel Details',
        'Sports Kit',
        'Lodging-(Triple)',
        'OPA',
        'Local Transport (Abroad)',
        'Equipment/Consumable',
        'Insurance - Personal Accident',
        'Entry Fee For Event',
        'Visa Fee',
        'Extra Baggage',
        'Lodging-(Double)',
        'Filed of Play',
        'Local Transport (Domestic)'
    ];
    
    // Generate athlete budget table
    const athleteTableBody = document.getElementById('athlete_budget_table_body');
    athleteTableBody.innerHTML = '';
    if (totalAthletes > 0) {
        budgetHeads.forEach((budgetHead, index) => {
            addBudgetRow(index + 1, proposalHead, budgetHead, totalAthletes, totalDays, 'athlete');
        });
    } else {
        athleteTableBody.innerHTML = '<tr><td colspan="9" class="text-center text-muted">No athletes selected</td></tr>';
    }
    
    // Generate coach/manager budget table
    const coachManagerTableBody = document.getElementById('coach_manager_budget_table_body');
    coachManagerTableBody.innerHTML = '';
    if (totalCoachesManagers > 0) {
        budgetHeads.forEach((budgetHead, index) => {
            addBudgetRow(index + 1, proposalHead, budgetHead, totalCoachesManagers, totalDays, 'coach_manager');
        });
    } else {
        coachManagerTableBody.innerHTML = '<tr><td colspan="9" class="text-center text-muted">No coaches or managers selected</td></tr>';
    }
    
    // Calculate initial totals
    calculateSectionTotal('athlete');
    calculateSectionTotal('coach_manager');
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
                <option value="INR" selected>INR (₹)</option>
                <option value="USD">USD ($)</option>
                <option value="EUR">EUR (€)</option>
                <option value="GBP">GBP (£)</option>
            </select>
        </td>
        <td data-label="Rate (per day)"><input type="number" class="form-control form-control-sm rate-input" value="0" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Conversion Rate"><input type="number" class="form-control form-control-sm conversion-rate" value="1.00" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')" readonly></td>
        <td data-label="Total Amount" class="row-total"><strong>₹ 0.00</strong></td>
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
    row.querySelector('.row-total').innerHTML = `<strong>₹ ${total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong>`;
    
    // Update section total and grand total
    calculateSectionTotal(section);
    calculateGrandTotal();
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
        sectionTotalElement.innerHTML = `<strong>₹ ${sectionTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</strong>`;
    }
    if (sectionSummaryElement) {
        sectionSummaryElement.textContent = `₹ ${sectionTotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }
    
    return sectionTotal;
}

function calculateGrandTotal() {
    const athleteTotal = calculateSectionTotal('athlete');
    const coachManagerTotal = calculateSectionTotal('coach_manager');
    const grandTotal = athleteTotal + coachManagerTotal;
    
    updateGrandTotal(grandTotal);
}

function updateGrandTotal(total) {
    document.getElementById('grand_total').textContent = `₹ ${total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    document.getElementById('proposed_budget').value = total.toFixed(2);
}

// Search stakeholder by unique ID
function searchStakeholder(event, type) {
    if (event.key === 'Enter') {
        event.preventDefault();
        const searchInput = document.getElementById(`${type}_search`);
        const uniqueId = searchInput.value.trim();
        
        console.log('Search triggered for type:', type, 'uniqueId:', uniqueId);
        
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
        const url = `/federation-admin/proposals/stakeholder/search?unique_id=${encodeURIComponent(uniqueId)}&type=${backendType}`;
        console.log('Fetching from URL:', url);
        
        fetch(url, {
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
            console.log('Response data:', data);
            if (data.success && data.stakeholder) {
                // Add default scheme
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
}

// Show add more message
function showAddMoreMessage(type) {
    const searchInput = document.getElementById(`${type}_search`);
    searchInput.focus();
    showToast('Enter Unique ID in the search box above and press Enter to add more ' + type + 's', 'info', 'How to Add');
}

// Manual search function (triggered by button click)
function manualSearch(type) {
    const searchInput = document.getElementById(`${type}_search`);
    const uniqueId = searchInput.value.trim();
    
    console.log('Manual search triggered for type:', type, 'uniqueId:', uniqueId);
    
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
    const url = `/federation-admin/proposals/stakeholder/search?unique_id=${encodeURIComponent(uniqueId)}&type=${backendType}`;
    console.log('Fetching from URL:', url);
    
    fetch(url, {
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
        console.log('Response data:', data);
        if (data.success && data.stakeholder) {
            // Add default scheme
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

// Add new budget row manually
function addNewBudgetRow(section = 'athlete') {
    const tableBody = document.getElementById(`${section}_budget_table_body`);
    const proposalHead = document.getElementById('proposal_head_name').value;
    const rowCount = tableBody.querySelectorAll('.budget-row').length + 1;
    
    // Get max players for this section
    const maxPlayers = section === 'athlete' ? selectedStakeholders.athlete.length : (selectedStakeholders.coach.length + selectedStakeholders.manager.length);
    
    const row = document.createElement('tr');
    row.className = `budget-row ${section}-budget-row`;
    row.innerHTML = `
        <td data-label="S.No">${rowCount}</td>
        <td data-label="Budget Head"><input type="text" class="form-control form-control-sm" placeholder="Budget Head"></td>
        <td data-label="Total No of Players"><input type="number" class="form-control form-control-sm" value="0" min="0" max="${maxPlayers}" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Total No of Days"><input type="number" class="form-control form-control-sm" value="1" min="1" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Currency">
            <select class="form-select form-select-sm currency-select" onchange="calculateRowTotal(this, '${section}')">
                <option value="INR" selected>INR (₹)</option>
                <option value="USD">USD ($)</option>
                <option value="EUR">EUR (€)</option>
                <option value="GBP">GBP (£)</option>
            </select>
        </td>
        <td data-label="Rate (per day)"><input type="number" class="form-control form-control-sm rate-input" value="0" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')"></td>
        <td data-label="Conversion Rate"><input type="number" class="form-control form-control-sm conversion-rate" value="1.00" min="0" step="0.01" onchange="calculateRowTotal(this, '${section}')" readonly></td>
        <td data-label="Total Amount" class="row-total"><strong>₹ 0.00</strong></td>
        <td data-label="Action">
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
        row.querySelector('td:first-child').textContent = index + 1;
    });
}

// Handle brochure upload with validation
function handleBrochureUpload(input) {
    const file = input.files[0];
    if (!file) {
        const actionsDiv = document.getElementById('brochure_actions');
        if (actionsDiv) actionsDiv.style.display = 'none';
        uploadedBrochure = null;
        document.getElementById('step2NextBtn').disabled = true;
        stepCompleted[2] = false;
        updateStepperAccess();
        return;
    }
    
    // Validate file size (5MB)
    if (file.size > 5 * 1024 * 1024) {
        showToast('File size must be less than 5MB', 'error', 'File Size Error');
        input.value = '';
        input.setCustomValidity('File size must be less than 5MB');
        input.reportValidity();
        document.getElementById('step2NextBtn').disabled = true;
        stepCompleted[2] = false;
        updateStepperAccess();
        return;
    }
    
    // Validate file type
    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!allowedTypes.includes(file.type)) {
        showToast('Only PDF, JPG, and PNG files are allowed', 'error', 'File Type Error');
        input.value = '';
        input.setCustomValidity('Only PDF, JPG, and PNG files are allowed');
        input.reportValidity();
        document.getElementById('step2NextBtn').disabled = true;
        stepCompleted[2] = false;
        updateStepperAccess();
        return;
    }
    
    // Clear any previous validation errors
    input.setCustomValidity('');
    
    uploadedBrochure = file;
    const actionsDiv = document.getElementById('brochure_actions');
    if (actionsDiv) actionsDiv.style.display = 'block';
    
    // Enable next button after successful brochure upload
    document.getElementById('step2NextBtn').disabled = false;
    stepCompleted[2] = true;
    updateStepperAccess();
    
    showToast('Brochure uploaded successfully', 'success', 'Upload Success');
}

// View brochure
function viewBrochure() {
    if (!uploadedBrochure) {
        showToast('No brochure uploaded', 'warning');
        return;
    }
    
    const url = URL.createObjectURL(uploadedBrochure);
    window.open(url, '_blank');
}

// Download brochure
function downloadBrochure() {
    if (!uploadedBrochure) {
        showToast('No brochure uploaded', 'warning');
        return;
    }
    
    const url = URL.createObjectURL(uploadedBrochure);
    const a = document.createElement('a');
    a.href = url;
    a.download = uploadedBrochure.name;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

// Update stakeholder scheme
function updateStakeholderScheme(type, id, scheme) {
    const stakeholder = selectedStakeholders[type].find(s => s.id === id);
    if (stakeholder) {
        stakeholder.scheme = scheme;
    }
}

// Mark tab as visited
function markTabVisited(tabType) {
    visitedTabs[tabType] = true;
    updateTabIndicators();
}

// Update tab visual indicators
function updateTabIndicators() {
    Object.keys(visitedTabs).forEach(tabType => {
        const tabButton = document.getElementById(`${tabType}s-tab`);
        if (visitedTabs[tabType]) {
            if (!tabButton.querySelector('.visited-indicator')) {
                const indicator = document.createElement('span');
                indicator.className = 'visited-indicator badge bg-success ms-1';
                indicator.innerHTML = '<i class="fas fa-check"></i>';
                tabButton.appendChild(indicator);
            }
        }
    });
}

// Update stepper access based on completed steps
function updateStepperAccess() {
    for (let i = 2; i <= 4; i++) {
        const stepIndicator = document.getElementById(`step-${i}-indicator`);
        if (stepCompleted[i - 1]) {
            stepIndicator.style.cursor = 'pointer';
            stepIndicator.classList.remove('disabled');
        } else {
            stepIndicator.style.cursor = 'not-allowed';
            stepIndicator.classList.add('disabled');
        }
    }
}

// Validate stepper navigation
function validateStepNavigation(step) {
    if (step === 1) {
        goToStep(1);
        return;
    }
    
    // Check if previous step is completed
    if (!stepCompleted[step - 1]) {
        showToast(`Please complete Step ${step - 1} before proceeding to Step ${step}.`, 'warning', 'Step Validation');
        return;
    }
    
    // Additional validation for step 4
    if (step === 4) {
        const allTabsVisited = Object.values(visitedTabs).every(visited => visited);
        if (!allTabsVisited) {
            const unvisitedTabs = Object.keys(visitedTabs).filter(tab => !visitedTabs[tab]);
            showToast(`Please visit all stakeholder tabs before proceeding to Step 4. Unvisited tabs: ${unvisitedTabs.map(tab => tab.charAt(0).toUpperCase() + tab.slice(1)).join(', ')}`, 'warning', 'Tab Validation');
            return;
        }
        stepCompleted[3] = true;
    }
    
    goToStep(step);
}

// Validate all tabs visited before going to step 4
function validateAndNextStep(step) {
    if (step === 4) {
        const allTabsVisited = Object.values(visitedTabs).every(visited => visited);
        if (!allTabsVisited) {
            const unvisitedTabs = Object.keys(visitedTabs).filter(tab => !visitedTabs[tab]);
            showToast(`Please visit all stakeholder tabs before proceeding to Step 4. Unvisited tabs: ${unvisitedTabs.map(tab => tab.charAt(0).toUpperCase() + tab.slice(1)).join(', ')}`, 'warning', 'Tab Validation');
            return;
        }
        stepCompleted[3] = true;
        updateStepperAccess();
    }
    nextStep(step);
}

function goToStep(step) {
    document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.stepper-item').forEach(el => el.classList.remove('active'));
    
    document.getElementById('step-' + step).classList.add('active');
    document.getElementById('step-' + step + '-indicator').classList.add('active');
    
    for (let i = 1; i < step; i++) {
        document.getElementById('step-' + i + '-indicator').classList.add('completed');
    }
    
    if (step === 4) {
        generateBudgetTable();
    }
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Toast notification function
function showToast(message, type = 'success', title = '') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toast-icon');
    const toastTitle = document.getElementById('toast-title');
    const toastMessage = document.getElementById('toast-message');
    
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

</script>
@endsection