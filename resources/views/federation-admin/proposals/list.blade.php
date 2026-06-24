@extends('layouts.federation-admin')
@section('title', 'View Proposals')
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
    <!-- Header with Logos -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo1.jpeg') }}" alt="Logo 1" style="width: 60px; height: 60px; object-fit: contain;">
            <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo 2" style="width: 60px; height: 60px; object-fit: contain;">
            <div>
                <h1 class="h3 mb-0" style="color: var(--text-color);">View Proposals</h1>
                <p class="mb-0" style="color: var(--text-muted);">View and manage all your proposals</p>
            </div>
        </div>
        <a href="{{ route('federation-admin.proposals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Proposal
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">Pending With Me</h6>
                    <h3 class="mb-0">{{ $stats['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h6 class="card-title mb-2">Approved Proposals</h6>
                    <h3 class="mb-0">{{ $stats['approved'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-undo fa-2x mb-2"></i>
                    <h6 class="card-title mb-2">Returned Proposals</h6>
                    <h3 class="mb-0">{{ $stats['return'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-list fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">Total Proposals</h6>
                    <h3 class="mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
    
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="card-body text-dark text-center">
                    <i class="fas fa-rupee-sign fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">Proposed Amount</h6>
                    <h5 class="mb-0">Rs {{ number_format($stats['proposed_amount'], 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">Approved Amount</h6>
                    <h5 class="mb-0">Rs {{ number_format($stats['approved_amount'], 2) }}</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposals List -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0" style="color: var(--text-color);">All Proposals</h5>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control form-control-sm" id="searchInput" placeholder="Search proposals..." style="width: 200px;">
                            <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                                <option value="">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                <option value="return">Returned</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($proposals->count() > 0)
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-hover table-sm" id="proposalsTable" style="font-size: 16px; min-width: 1200px;">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Proposal ID</th>
                                    <th>Proposal Head</th>
                                    <th>CATEGORY</th>
                                    <th>Start date and end date</th>
                                    <th>Proposed BUDGET</th>
                                    <th>TOURNAMENT NAME</th>
                                    <th>SPORT</th>
                                    <th>Created Date</th>
                                    <th>STATUS</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proposals as $index => $proposal)
                                @php
                                    $officerProposal = $officerProposals->get($proposal->id);
                                    $hasOfficerChanges = $officerProposal !== null;
                                @endphp
                                <tr class="proposal-row" data-status="{{ $proposal->status }}" {{ $hasOfficerChanges ? 'style=background-color: #f8f9fa;' : '' }}>
                                    <td data-label="S.No">{{ $proposals->firstItem() + $index }}</td>
                                    <td data-label="Proposal ID">
                                        <strong>{{ $proposal->proposal_id }}</strong>
                                    </td>
                                    <td data-label="Proposal Head">{{ $proposal->proposal_head_name ?? 'N/A' }}</td>
                                    <td data-label="CATEGORY">{{ $proposal->category ?? 'N/A' }}</td>
                                    <td data-label="Start date and end date">
                                        @if($proposal->start_date && $proposal->end_date)
                                            {{ $proposal->start_date->format('M d, Y') }} - {{ $proposal->end_date->format('M d, Y') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td data-label="Proposed BUDGET">
                                        @if($hasOfficerChanges)
                                            @php
                                                $originalBudget = $proposal->proposed_budget;
                                                $officerBudget = $officerProposal->proposed_budget;
                                                $budgetColor = '';
                                                if ($officerBudget > $originalBudget) {
                                                    $budgetColor = 'color: #dc3545; font-weight: bold;';
                                                } elseif ($officerBudget < $originalBudget) {
                                                    $budgetColor = 'color: #28a745; font-weight: bold;';
                                                }
                                            @endphp
                                            <div>
                                                <small class="text-muted">Proposed Amount: Rs {{ number_format($originalBudget, 2) }}</small><br>
                                                <span style="{{ $budgetColor }}">Approved Amount: Rs{{ number_format($officerBudget, 2) }}</span>

                                            </div>
                                        @else
                                            Rs {{ number_format($proposal->proposed_budget, 2) }}
                                        @endif
                                    </td>
                                    <td data-label="TOURNAMENT NAME">{{ $proposal->tournament_name ?? 'N/A' }}</td>
                                    <td data-label="SPORT">{{ $proposal->sport ? ucfirst(str_replace('-', ' ', $proposal->sport)) : 'N/A' }}</td>
                                    <td data-label="Created Date">{{ $proposal->created_at->format('M d, Y') }}</td>
                                    <td data-label="STATUS">
                                        @if($proposal->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($proposal->status == 'in_progress')
                                            <span class="badge bg-info">In Progress</span>
                                        @elseif($proposal->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                            @if($hasOfficerChanges)
                                                <br><small class="text-success">By {{ $officerProposal->officer->name ?? 'Officer' }}</small>
                                                <br><small class="text-muted">{{ $officerProposal->updated_at->setTimezone('Asia/Kolkata')->format('M d, Y H:i') }}</small>
                                            @endif
                                        @elseif($proposal->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($proposal->status == 'return')
                                            <span class="badge" style="background-color: #6c757d;">Returned</span>
                                            @if($proposal->return_step)
                                                <br><small class="text-muted">Step {{ $proposal->return_step }}</small>
                                            @endif
                                            <br><button type="button" class="btn btn-xs btn-outline-warning mt-1" onclick="showReturnComments({{ $proposal->id }})" title="View Return Comments">
                                                <i class="fas fa-comment"></i>
                                            </button>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($proposal->status) }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Actions">
                                        <button type="button" class="btn btn-sm btn-outline-info me-1" onclick="previewProposal({{ $proposal->id }})" title="Preview">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @if(in_array($proposal->status, ['return']))
                                            <a href="{{ route('federation-admin.proposals.edit', $proposal->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProposal({{ $proposal->id }})" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $proposals->firstItem() ?? 0 }} to {{ $proposals->lastItem() ?? 0 }} of {{ $proposals->total() }} proposals
                        </div>
                        <div>
                            {{ $proposals->links() }}
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No proposals found.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<style>
.table-responsive {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
}

.table-sm th, .table-sm td {
    padding: 0.5rem;
    font-size: 13px;
}

.btn-sm {
    font-size: 11px;
    padding: 0.25rem 0.5rem;
}

.btn-xs {
    font-size: 9px;
    padding: 0.15rem 0.3rem;
}

.btn-xs .fas {
    font-size: 8px;
}

@media (max-width: 768px) {
    .table-sm {
        font-size: 12px;
    }
    .btn-sm {
        font-size: 10px;
        padding: 0.2rem 0.4rem;
    }
    .btn-xs {
        font-size: 8px;
        padding: 0.1rem 0.2rem;
    }
    
    /* Statistics Cards */
    .col-md-2 {
        margin-bottom: 1rem;
    }
    
    .card-body h6 {
        font-size: 12px;
    }
    
    .card-body h3, .card-body h5 {
        font-size: 16px;
    }
    
    /* Header */
    .d-flex.gap-3 img {
        width: 40px !important;
        height: 40px !important;
    }
    
    h1.h3 {
        font-size: 1.1rem;
    }
    
    /* Table Responsive */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
        margin: 0 -0.75rem;
        padding: 0 0.75rem;
    }
    
    .table {
        min-width: 1000px;
        font-size: 11px;
    }
    
    .table th,
    .table td {
        padding: 0.5rem 0.25rem;
        white-space: nowrap;
    }
}

@media (max-width: 576px) {
    .container-fluid {
        padding-left: 8px;
        padding-right: 8px;
    }
    
    .card-body {
        padding: 0.75rem;
    }
    
    /* Search and Filter */
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .d-flex.gap-2 input,
    .d-flex.gap-2 select {
        width: 100% !important;
    }
}
</style>

<script>
// Search and Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('searchInput').addEventListener('input', function() {
        filterTable();
    });

    document.getElementById('statusFilter').addEventListener('change', function() {
        filterTable();
    });
});

function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.proposal-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const status = row.getAttribute('data-status');
        
        const matchesSearch = text.includes(searchTerm);
        const matchesStatus = !statusFilter || status === statusFilter;
        
        if (matchesSearch && matchesStatus) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function previewProposal(id) {
    // Create modal for preview
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Proposal Preview</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-success" onclick="downloadProposalPreview()" title="Download Preview">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body" id="previewContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Fetch proposal details from API
    fetch(`/federation-admin/proposals/${id}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const proposal = data.proposal;
            currentProposalData = proposal; // Store for PDF generation
            let stakeholdersHtml = '';
            let budgetHtml = '';
            
            // Generate stakeholders table (Officer Approved or Original)
            if (proposal.officer_stakeholders && proposal.officer_stakeholders.length > 0) {
                stakeholdersHtml = `
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">Stakeholders</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-primary">
                                                <tr><th>Type</th><th>Name</th><th>Unique ID</th><th>Scheme</th></tr>
                                            </thead>
                                            <tbody>
                                                ${proposal.officer_stakeholders.map(s => `
                                                    <tr>
                                                        <td><span class="badge bg-info">${s.type === 'scientist' ? 'Manager' : s.type.charAt(0).toUpperCase() + s.type.slice(1)}</span></td>
                                                        <td>${s.name}</td>
                                                        <td><strong>${s.unique_id}</strong></td>
                                                        <td><span class="badge ${s.scheme === 'cost_to_government' ? 'bg-success' : 'bg-warning'}">${s.scheme === 'cost_to_government' ? 'Cost to Govt' : 'No Cost to Govt'}</span></td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else if (proposal.stakeholders && proposal.stakeholders.length > 0) {
                stakeholdersHtml = `
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">Stakeholders</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-primary">
                                                <tr><th>Type</th><th>Name</th><th>Unique ID</th><th>Scheme</th></tr>
                                            </thead>
                                            <tbody>
                                                ${proposal.stakeholders.map(s => `
                                                    <tr>
                                                        <td><span class="badge bg-info">${s.type}</span></td>
                                                        <td>${s.name}</td>
                                                        <td><strong>${s.unique_id}</strong></td>
                                                        <td><span class="badge ${s.scheme === 'cost_to_government' ? 'bg-success' : 'bg-warning'}">${s.scheme === 'cost_to_government' ? 'Cost to Govt' : 'No Cost to Govt'}</span></td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                stakeholdersHtml = '<p class="text-muted">No stakeholders added</p>';
            }
            
            // Generate budget tables with separate sections
            if (proposal.budget_details && proposal.budget_details.length > 0) {
                // Filter budget details by section for proposed budget
                const proposedAthleteBudget = proposal.budget_details.filter(detail => !detail.section || detail.section === 'athlete');
                const proposedCoachManagerBudget = proposal.budget_details.filter(detail => detail.section === 'coach_manager');
                
                budgetHtml = `<h6 class="text-success mb-3">Proposed Budget Breakdown</h6>`;
                
                // Proposed Athlete Budget
                if (proposedAthleteBudget.length > 0) {
                    budgetHtml += `
                        <h6 class="text-primary mb-2">Proposed Athlete Budget</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered">
                                <thead class="table-success">
                                    <tr><th>Budget Head</th><th>Players</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total</th></tr>
                                </thead>
                                <tbody>
                                    ${proposedAthleteBudget.map(b => `
                                        <tr>
                                            <td>${b.budget_head}</td>
                                            <td>${b.total_players}</td>
                                            <td>${b.total_days}</td>
                                            <td>${b.currency}</td>
                                            <td>Rs ${b.rate_per_day}</td>
                                            <td>${b.conversion_rate}</td>
                                            <td><strong>Rs ${b.total_amount}</strong></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;
                }
                
                // Proposed Coach/Manager Budget
                if (proposedCoachManagerBudget.length > 0) {
                    budgetHtml += `
                        <h6 class="text-danger mb-2">Proposed Coach/Manager Budget</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered">
                                <thead class="table-danger">
                                    <tr><th>Budget Head</th><th>Coach/Manager</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total</th></tr>
                                </thead>
                                <tbody>
                                    ${proposedCoachManagerBudget.map(b => `
                                        <tr>
                                            <td>${b.budget_head}</td>
                                            <td>${b.total_players}</td>
                                            <td>${b.total_days}</td>
                                            <td>${b.currency}</td>
                                            <td>Rs ${b.rate_per_day}</td>
                                            <td>${b.conversion_rate}</td>
                                            <td><strong>Rs ${b.total_amount}</strong></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;
                }
                
                // Add approved budget table if exists
                if (proposal.approved_budget_details && proposal.approved_budget_details.length > 0) {
                    // Filter approved budget details by section
                    const approvedAthleteBudget = proposal.approved_budget_details.filter(detail => !detail.section || detail.section === 'athlete');
                    const approvedCoachManagerBudget = proposal.approved_budget_details.filter(detail => detail.section === 'coach_manager');
                    
                    budgetHtml += `<h6 class="text-primary mb-3">Approved Budget Breakdown</h6>`;
                    
                    // Approved Athlete Budget
                    if (approvedAthleteBudget.length > 0) {
                        budgetHtml += `
                            <h6 class="text-info mb-2">Approved Athlete Budget</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-primary">
                                        <tr><th>Budget Head</th><th>Players</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total</th></tr>
                                    </thead>
                                    <tbody>
                                        ${approvedAthleteBudget.map(b => `
                                            <tr>
                                                <td>${b.budget_head}</td>
                                                <td>${b.total_players}</td>
                                                <td>${b.total_days}</td>
                                                <td>${b.currency}</td>
                                                <td>Rs ${b.rate_per_day}</td>
                                                <td>${b.conversion_rate}</td>
                                                <td><strong>Rs ${b.total_amount}</strong></td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        `;
                    }
                    
                    // Approved Coach/Manager Budget
                    if (approvedCoachManagerBudget.length > 0) {
                        budgetHtml += `
                            <h6 class="text-success mb-2">Approved Coach/Manager Budget</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-success">
                                        <tr><th>Budget Head</th><th>Coach/Manager</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total</th></tr>
                                    </thead>
                                    <tbody>
                                        ${approvedCoachManagerBudget.map(b => `
                                            <tr>
                                                <td>${b.budget_head}</td>
                                                <td>${b.total_players}</td>
                                                <td>${b.total_days}</td>
                                                <td>${b.currency}</td>
                                                <td>Rs ${b.rate_per_day}</td>
                                                <td>${b.conversion_rate}</td>
                                                <td><strong>Rs ${b.total_amount}</strong></td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        `;
                    }
                }
            } else {
                budgetHtml = '<p class="text-muted">No budget details added</p>';
            }
            
            document.getElementById('previewContent').innerHTML = `
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr><th width="40%">Proposal ID</th><td><strong>${proposal.proposal_id}</strong></td></tr>
                            <tr><th>Proposal Head</th><td>${proposal.proposal_head_name}</td></tr>
                            <tr><th>Category</th><td>${proposal.category}</td></tr>
                            <tr><th>Tournament Name</th><td>${proposal.tournament_name}</td></tr>
                            <tr><th>Sport</th><td>${proposal.sport}</td></tr>
                            ${proposal.venue ? `<tr><th>Venue</th><td>${proposal.venue}</td></tr>` : ''}
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr><th width="40%">Start Date</th><td>${proposal.start_date}</td></tr>
                            <tr><th>End Date</th><td>${proposal.end_date}</td></tr>
                            <tr><th>Proposed Budget</th><td><strong>Rs ${proposal.proposed_budget}</strong></td></tr>
                            ${proposal.approved_budget && proposal.approved_budget != proposal.proposed_budget ? `<tr><th>Approved Budget</th><td><strong style="color: ${parseFloat(proposal.approved_budget) > parseFloat(proposal.proposed_budget) ? '#dc3545' : '#28a745'};">Rs ${proposal.approved_budget}</strong></td></tr>` : ''}
                            <tr><th>Status</th><td><span class="badge bg-${proposal.status.toLowerCase() === 'pending' ? 'warning' : proposal.status.toLowerCase() === 'approved' ? 'success' : proposal.status.toLowerCase() === 'rejected' ? 'danger' : 'info'}">${proposal.status}</span></td></tr>
                            ${proposal.tournament_brochure ? `<tr><th>Brochure</th><td><a href="${proposal.tournament_brochure}" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> View</a></td></tr>` : ''}
                        </table>
                    </div>
                </div>
                ${proposal.kit_details && proposal.kit_details.length > 0 ? `
                <div class="mb-4">
                    <h6 class="text-primary"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Size</th>
                                    <th>Brand</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${proposal.kit_details.map(kit => `
                                    <tr>
                                        <td>${kit.item || '-'}</td>
                                        <td>${kit.size || '-'}</td>
                                        <td>${kit.brand || '-'}</td>
                                        <td>${kit.notes || '-'}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
                ` : ''}
                ${proposal.step1_comments ? `
                <div class="mb-3">
                    <div class="card border-secondary">
                        <div class="card-body">
                            <strong>Tournament Details Comments:</strong> ${proposal.step1_comments}
                        </div>
                    </div>
                </div>
                ` : ''}
                
                ${proposal.tournament_events && Array.isArray(proposal.tournament_events) && proposal.tournament_events.length > 0 ? `
                <div class="mb-4">
                    <h6>Tournament Events</h6>
                    <div class="d-flex flex-wrap gap-2">
                        ${proposal.tournament_events.map(event => `<span class="badge bg-primary">${event}</span>`).join('')}
                    </div>
                </div>
                ` : '<div class="mb-4"><h6>Tournament Events</h6><p class="text-muted">No events mapped for this tournament</p></div>'}
                ${proposal.step2_comments ? `
                <div class="mb-3">
                    <div class="card border-secondary">
                        <div class="card-body">
                            <strong>Stakeholder Details Comments:</strong> ${proposal.step2_comments}
                        </div>
                    </div>
                </div>
                ` : ''}
                
                <div class="mb-4">
                    <h6>Stakeholders Information</h6>
                    ${stakeholdersHtml}
                </div>
                ${proposal.step3_comments ? `
                <div class="mb-3">
                    <div class="card border-secondary">
                        <div class="card-body">
                            <strong>Budget Details Comments:</strong> ${proposal.step3_comments}
                        </div>
                    </div>
                </div>
                ` : ''}
                
                <div class="mb-4">
                    <h6>Budget Details</h6>
                    ${budgetHtml}
                </div>
                ${proposal.budget_comments ? `
                <div class="mb-3">
                    <div class="card border-secondary">
                        <div class="card-body">
                            <strong>Budget Comments:</strong> ${proposal.budget_comments}
                        </div>
                    </div>
                </div>
                ` : ''}
                
                ${proposal.admin_session_content ? `
                <div class="mb-4">
                    <h6>Admin Final Comments</h6>
                    <div class="card border-info">
                        <div class="card-body">
                            ${proposal.admin_session_content}
                        </div>
                    </div>
                </div>
                ` : ''}
            `;
        } else {
            document.getElementById('previewContent').innerHTML = '<div class="alert alert-danger">Failed to load proposal details</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('previewContent').innerHTML = '<div class="alert alert-danger">Error loading proposal details</div>';
    });
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

function deleteProposal(id) {
    if (!confirm('Are you sure you want to delete this proposal?')) return;
    
    fetch(`/federation-admin/proposals/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success', 'Success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast('Failed to delete proposal', 'error', 'Error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error deleting proposal', 'error', 'Error');
    });
}

function showToast(message, type = 'info', title = 'Notification') {
    const toast = document.getElementById('toast');
    const toastIcon = document.getElementById('toast-icon');
    const toastTitle = document.getElementById('toast-title');
    const toastMessage = document.getElementById('toast-message');
    
    // Set content
    toastTitle.textContent = title;
    toastMessage.textContent = message;
    
    // Reset classes
    toast.className = 'toast';
    toastIcon.className = 'fas me-2';
    
    // Set type-specific styling
    switch(type) {
        case 'success':
            toast.classList.add('border-success');
            toastIcon.classList.add('fa-check-circle', 'text-success');
            break;
        case 'error':
            toast.classList.add('border-danger');
            toastIcon.classList.add('fa-exclamation-circle', 'text-danger');
            break;
        case 'warning':
            toast.classList.add('border-warning');
            toastIcon.classList.add('fa-exclamation-triangle', 'text-warning');
            break;
        default:
            toast.classList.add('border-info');
            toastIcon.classList.add('fa-info-circle', 'text-info');
    }
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
    bsToast.show();
}

function downloadBudgetDetails(proposalId, officerProposalId) {
    // Show loading toast
    showToast('Preparing download...', 'info', 'Download');
    
    fetch(`/federation-admin/proposals/budget-comparison/${proposalId}/${officerProposalId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                generateAndDownloadBudgetPDF(data.original, data.officer, proposalId);
            } else {
                showToast('Failed to load budget details', 'error', 'Error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading budget details', 'error', 'Error');
        });
}

function generateAndDownloadBudgetPDF(original, officer, proposalId) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Header
    doc.setFontSize(18);
    doc.text('Budget Details Comparison', 105, 20, { align: 'center' });
    doc.setFontSize(12);
    doc.text(`Proposal ID: ${proposalId}`, 105, 30, { align: 'center' });
    doc.text(`Generated on: ${new Date().toLocaleString()}`, 105, 38, { align: 'center' });
    
    // Note
    doc.setFontSize(10);
    //doc.text('Note: Values in red indicate increases, values in green indicate decreases from original proposal.', 20, 50);
    
    // Prepare table data
    const officerBudgetMap = {};
    if (officer.budget_details_data) {
        officer.budget_details_data.forEach(item => {
            officerBudgetMap[item.budget_head] = item;
        });
    }
    
    const tableData = [];
    original.budget_details.forEach((originalItem, index) => {
        const officerItem = officerBudgetMap[originalItem.budget_head];
        
        const rateAmount = officerItem ? parseFloat(officerItem.rate_per_day) : parseFloat(originalItem.rate_per_day);
        const totalAmount = officerItem ? parseFloat(officerItem.total_amount) : parseFloat(originalItem.total_amount);
        
        tableData.push([
            index + 1,
            originalItem.budget_head,
            officerItem ? officerItem.total_players : originalItem.total_players,
            officerItem ? officerItem.total_days : originalItem.total_days,
            officerItem ? officerItem.currency : originalItem.currency,
            `Rs ${rateAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`,
            officerItem ? parseFloat(officerItem.conversion_rate).toFixed(2) : parseFloat(originalItem.conversion_rate).toFixed(2),
            `Rs ${totalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`
        ]);
    });
    
    // Create table
    doc.autoTable({
        head: [['S.No', 'Budget Head', 'Players', 'Days', 'Currency', 'Rate per Day', 'Conv. Rate', 'Total Amount']],
        body: tableData,
        startY: 60,
        styles: { fontSize: 9, cellPadding: 2.5 },
        headStyles: { fillColor: [66, 139, 202], textColor: 255, fontSize: 10 },
        columnStyles: {
            0: { halign: 'center', cellWidth: 15 },
            1: { cellWidth: 35 },
            2: { halign: 'center', cellWidth: 20 },
            3: { halign: 'center', cellWidth: 15 },
            4: { halign: 'center', cellWidth: 20 },
            5: { halign: 'right', cellWidth: 28, fontStyle: 'bold' },
            6: { halign: 'center', cellWidth: 20 },
            7: { halign: 'right', cellWidth: 37, fontStyle: 'bold' }
        },
        foot: [['', '', '', '', '', '', 'Total Budget:', `Rs ${parseFloat(officer.proposed_budget).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`]],
        footStyles: { fillColor: [240, 240, 240], textColor: 0, fontStyle: 'bold', fontSize: 10 }
    });
    
    // Summary section
    const finalY = doc.lastAutoTable.finalY + 15;
    doc.setFontSize(13);
    doc.text('Budget Summary:', 20, finalY);
    doc.setFontSize(11);
    const originalAmount = parseFloat(original.proposed_budget);
    const approvedAmount = parseFloat(officer.proposed_budget);
    const difference = approvedAmount - originalAmount;
    
    doc.text(`Original Proposed Budget: Rs ${originalAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`, 20, finalY + 10);
    doc.text(`Officer Approved Budget: Rs ${approvedAmount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`, 20, finalY + 18);
    doc.text(`Difference: Rs ${difference.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`, 20, finalY + 26);
    
    // Download PDF
    doc.save(`Budget_Details_Proposals_${proposalId}_${new Date().toISOString().split('T')[0]}.pdf`);
    
    showToast('Budget details PDF downloaded successfully!', 'success', 'Download Complete');
}

function showBudgetDetails(proposalId, officerProposalId) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Budget Details Comparison</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="budgetDetailsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading details...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    fetch(`/federation-admin/proposals/budget-comparison/${proposalId}/${officerProposalId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayBudgetDetails(data.original, data.officer);
            } else {
                document.getElementById('budgetDetailsContent').innerHTML = '<div class="alert alert-danger">Failed to load details</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('budgetDetailsContent').innerHTML = '<div class="alert alert-danger">Error loading details</div>';
        });
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

function displayBudgetDetails(original, officer) {
    let html = `
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Modified values are shown in color (Red = Increase, Green = Decrease)
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-dark">
                    <tr>
                        <th>S.No</th>
                        <th>Budget Head</th>
                        <th>Players</th>
                        <th>Days</th>
                        <th>Currency</th>
                        <th>Rate</th>
                        <th>Conv. Rate</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    const officerBudgetMap = {};
    if (officer.budget_details_data) {
        officer.budget_details_data.forEach(item => {
            officerBudgetMap[item.budget_head] = item;
        });
    }
    
    original.budget_details.forEach((originalItem, index) => {
        const officerItem = officerBudgetMap[originalItem.budget_head];
        
        html += `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${originalItem.budget_head}</strong></td>
                <td style="${officerItem && officerItem.total_players != originalItem.total_players ? (officerItem.total_players > originalItem.total_players ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">${officerItem ? officerItem.total_players : originalItem.total_players}</td>
                <td style="${officerItem && officerItem.total_days != originalItem.total_days ? (officerItem.total_days > originalItem.total_days ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">${officerItem ? officerItem.total_days : originalItem.total_days}</td>
                <td>${officerItem ? officerItem.currency : originalItem.currency}</td>
                <td style="${officerItem && officerItem.rate_per_day != originalItem.rate_per_day ? (officerItem.rate_per_day > originalItem.rate_per_day ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">Rs ${officerItem ? parseFloat(officerItem.rate_per_day).toFixed(2) : parseFloat(originalItem.rate_per_day).toFixed(2)}</td>
                <td style="${officerItem && officerItem.conversion_rate != originalItem.conversion_rate ? (officerItem.conversion_rate > originalItem.conversion_rate ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">${officerItem ? parseFloat(officerItem.conversion_rate).toFixed(2) : parseFloat(originalItem.conversion_rate).toFixed(2)}</td>
                <td style="${officerItem && officerItem.total_amount != originalItem.total_amount ? (officerItem.total_amount > originalItem.total_amount ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">Rs ${officerItem ? parseFloat(officerItem.total_amount).toFixed(2) : parseFloat(originalItem.total_amount).toFixed(2)}</td>
            </tr>
        `;
    });
    
    const totalColor = officer.proposed_budget != original.proposed_budget ? (officer.proposed_budget > original.proposed_budget ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : '';
    
    html += `
                </tbody>
                <tfoot>
                    <tr class="table-info">
                        <th colspan="7" class="text-end">Total Budget:</th>
                        <th style="${totalColor}">Rs ${parseFloat(officer.proposed_budget).toFixed(2)}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    
    document.getElementById('budgetDetailsContent').innerHTML = html;
}

function showReturnComments(proposalId) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Return Comments History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="returnCommentsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading comments...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    fetch(`/federation-admin/proposals/${proposalId}/return-comments`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayReturnComments(data.comments);
        } else {
            document.getElementById('returnCommentsContent').innerHTML = '<div class="alert alert-danger">Failed to load comments</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('returnCommentsContent').innerHTML = '<div class="alert alert-danger">Error loading comments</div>';
    });
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

function displayReturnComments(comments) {
    const stepNames = {
        1: 'Tournament Details',
        2: 'Stakeholder Details', 
        3: 'Budget Details',
        4: 'Admin Sanction'
    };
    
    let html = '';
    
    if (comments.length === 0) {
        html = '<div class="alert alert-info">No return comments found.</div>';
    } else {
        html = '<div class="timeline">';
        comments.forEach((comment, index) => {
            html += `
                <div class="card mb-3 border-warning">
                    <div class="card-header bg-warning text-dark">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Step ${comment.step_number}: ${stepNames[comment.step_number] || 'Unknown Step'}
                            </h6>
                            <small class="text-muted">${new Date(comment.returned_at).toLocaleString()}</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Officer:</strong> ${comment.officer_name || 'Unknown Officer'}</p>
                        <p class="mb-0"><strong>Comments:</strong></p>
                        <div class="bg-light p-3 rounded mt-2">
                            ${comment.comments}
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
    }
    
    document.getElementById('returnCommentsContent').innerHTML = html;
}

function showApprovedComments(proposalId) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approved Comments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="approvedCommentsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading comments...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    fetch(`/federation-admin/proposals/${proposalId}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.proposal.admin_session_content) {
            displayApprovedComments(data.proposal.admin_session_content);
        } else {
            document.getElementById('approvedCommentsContent').innerHTML = '<div class="alert alert-info">No approved comments found.</div>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('approvedCommentsContent').innerHTML = '<div class="alert alert-danger">Error loading comments</div>';
    });
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

function displayApprovedComments(content) {
    let html = `
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0">
                    <i class="fas fa-check-circle me-2"></i>
                    Officer Approval Comments
                </h6>
            </div>
            <div class="card-body">
                ${content}
            </div>
        </div>
    `;
    
    document.getElementById('approvedCommentsContent').innerHTML = html;
}

let currentProposalData = null;

function downloadProposalPreview() {
    if (!currentProposalData) {
        showToast('No proposal data available for download', 'warning', 'Warning');
        return;
    }
    
    if (typeof window.jspdf === 'undefined' && typeof jsPDF === 'undefined') {
        showToast('PDF library not available', 'error', 'Error');
        return;
    }
    
    const { jsPDF } = window.jspdf || { jsPDF: window.jsPDF };
    const doc = new jsPDF('p', 'mm', 'a4');
    
    // Page settings - Standard dimensions
    const pageWidth = doc.internal.pageSize.getWidth();
    const pageHeight = doc.internal.pageSize.getHeight();
    const margin = 15;
    const contentWidth = pageWidth - (margin * 2);
    let yPosition = margin;
    
    const proposal = currentProposalData;
    
    // Header with standard sizing
    doc.setFontSize(14);
    doc.setFont('helvetica', 'bold');
    doc.text('PROPOSAL PREVIEW DOCUMENT', pageWidth / 2, yPosition, { align: 'center' });
    yPosition += 8;
    
    doc.setFontSize(11);
    doc.text(`Proposal ID: ${proposal.proposal_id || 'N/A'}`, pageWidth / 2, yPosition, { align: 'center' });
    yPosition += 6;
    
    doc.setFontSize(9);
    doc.setFont('helvetica', 'normal');
    doc.text(`Generated Date: ${new Date().toLocaleDateString('en-IN')} ${new Date().toLocaleTimeString('en-IN')}`, pageWidth / 2, yPosition, { align: 'center' });
    yPosition += 8;
    
    // Border line
    doc.setLineWidth(0.5);
    doc.line(margin, yPosition, pageWidth - margin, yPosition);
    yPosition += 6;
    
    // Generate PDF content directly from proposal data
    // Step 1: Basic Information
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    yPosition = processText(doc, 'Step 1: Basic Information', yPosition, margin, contentWidth, pageHeight);
    
    const basicInfoData = [
        ['Proposal ID:', proposal.proposal_id || 'N/A'],
        ['Proposal Head:', proposal.proposal_head_name || 'N/A'],
        ['Tournament:', proposal.tournament_name || 'N/A'],
        ['Sport:', proposal.sport || 'N/A'],
        ['Category:', proposal.category || 'N/A'],
        ['Venue:', proposal.venue || 'N/A'],
        ['Status:', proposal.status || 'N/A']
    ];
    
    doc.autoTable({
        body: basicInfoData,
        startY: yPosition,
        margin: { left: margin, right: margin },
        styles: { fontSize: 9, cellPadding: 2 },
        columnStyles: { 0: { fontStyle: 'bold', cellWidth: 40 } },
        theme: 'plain'
    });
    yPosition = doc.lastAutoTable.finalY + 5;
    
    // Kit Details Table (if available)
    if (proposal.kit_details && proposal.kit_details.length > 0) {
        if (yPosition > pageHeight - 40) {
            doc.addPage();
            yPosition = margin;
        }
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        yPosition = processText(doc, 'Kit & Equipment Details:', yPosition, margin, contentWidth, pageHeight);
        
        const kitHeaders = ['Item', 'Size', 'Brand', 'Notes'];
        const kitData = proposal.kit_details.map(kit => [
            kit.item || '-',
            kit.size || '-',
            kit.brand || '-',
            kit.notes || '-'
        ]);
        
        doc.autoTable({
            head: [kitHeaders],
            body: kitData,
            startY: yPosition,
            margin: { left: margin, right: margin },
            styles: { fontSize: 8, cellPadding: 2 },
            headStyles: { fillColor: [41, 128, 185], textColor: 255 },
            theme: 'grid'
        });
        yPosition = doc.lastAutoTable.finalY + 10;
    } else {
        yPosition += 5;
    }
    
    // Step 2: Stakeholders (Officer Approved or Original)
    const stakeholdersToShow = proposal.officer_stakeholders && proposal.officer_stakeholders.length > 0 
        ? proposal.officer_stakeholders 
        : (proposal.stakeholders || []);
    
    if (stakeholdersToShow.length > 0) {
        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        yPosition = processText(doc, 'Step 2: Stakeholders', yPosition, margin, contentWidth, pageHeight);
        
        const stakeholderHeaders = ['Type', 'Name', 'Unique ID', 'Scheme'];
        const stakeholderData = stakeholdersToShow.map(stakeholder => {
            const stakeholderType = stakeholder.type === 'scientist' ? 'manager' : stakeholder.type;
            const schemeDisplay = stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government';
            
            return [
                stakeholderType.charAt(0).toUpperCase() + stakeholderType.slice(1),
                stakeholder.name || 'N/A',
                stakeholder.unique_id || 'N/A',
                schemeDisplay
            ];
        });
        
        doc.autoTable({
            head: [stakeholderHeaders],
            body: stakeholderData,
            startY: yPosition,
            margin: { left: margin, right: margin },
            styles: { fontSize: 8, cellPadding: 2 },
            headStyles: { fillColor: [0, 123, 255], textColor: [255, 255, 255] },
            theme: 'grid'
        });
        yPosition = doc.lastAutoTable.finalY + 10;
    }
    
    // Step 3: Budget Details
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    yPosition = processText(doc, 'Step 3: Budget Details', yPosition, margin, contentWidth, pageHeight);
    
    // Original Proposed Budget Details
    if (proposal.budget_details && proposal.budget_details.length > 0) {
        const budgetHeaders = ['Budget Head', 'Players', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
        const coachManagerBudgetHeaders = ['Budget Head', 'Coach/Manager', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
        
        // Filter original budget details by section
        const originalAthleteBudgetDetails = proposal.budget_details.filter(detail => 
            !detail.section || detail.section === 'athlete'
        );
        const originalCoachManagerBudgetDetails = proposal.budget_details.filter(detail => 
            detail.section === 'coach_manager'
        );
        
        // Original Athlete Budget Section
        if (originalAthleteBudgetDetails.length > 0) {
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processText(doc, 'Proposed Athlete Budget Details', yPosition, margin, contentWidth, pageHeight);
            
            const originalAthleteBudgetData = originalAthleteBudgetDetails.map(item => [
                item.budget_head || 'N/A',
                item.total_players || 0,
                item.total_days || 0,
                item.currency || 'INR',
                'Rs ' + parseFloat(item.rate_per_day || 0).toLocaleString('en-IN'),
                parseFloat(item.conversion_rate || 1).toFixed(2),
                'Rs ' + parseFloat(item.total_amount || 0).toLocaleString('en-IN')
            ]);
            
            doc.autoTable({
                head: [budgetHeaders],
                body: originalAthleteBudgetData,
                startY: yPosition,
                margin: { left: margin, right: margin },
                styles: { fontSize: 8, cellPadding: 2 },
                headStyles: { fillColor: [40, 167, 69], textColor: [255, 255, 255] },
                theme: 'grid'
            });
            yPosition = doc.lastAutoTable.finalY + 5;
            
            const originalAthleteTotal = originalAthleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'bold');
            doc.text(`Proposed Athlete Total: Rs ${originalAthleteTotal.toLocaleString('en-IN')}`, margin, yPosition);
            yPosition += 8;
        }
        
        // Original Coach/Manager Budget Section
        if (originalCoachManagerBudgetDetails.length > 0) {
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processText(doc, 'Proposed Coach/Manager Budget Details', yPosition, margin, contentWidth, pageHeight);
            
            const originalCoachManagerBudgetData = originalCoachManagerBudgetDetails.map(item => [
                item.budget_head || 'N/A',
                item.total_players || 0,
                item.total_days || 0,
                item.currency || 'INR',
                'Rs ' + parseFloat(item.rate_per_day || 0).toLocaleString('en-IN'),
                parseFloat(item.conversion_rate || 1).toFixed(2),
                'Rs ' + parseFloat(item.total_amount || 0).toLocaleString('en-IN')
            ]);
            
            doc.autoTable({
                head: [coachManagerBudgetHeaders],
                body: originalCoachManagerBudgetData,
                startY: yPosition,
                margin: { left: margin, right: margin },
                styles: { fontSize: 8, cellPadding: 2 },
                headStyles: { fillColor: [220, 53, 69], textColor: [255, 255, 255] },
                theme: 'grid'
            });
            yPosition = doc.lastAutoTable.finalY + 5;
            
            const originalCoachManagerTotal = originalCoachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'bold');
            doc.text(`Proposed Coach/Manager Total: Rs ${originalCoachManagerTotal.toLocaleString('en-IN')}`, margin, yPosition);
            yPosition += 8;
        }
        
        // Add original total budget
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        doc.text(`Total Proposed Budget: Rs ${parseFloat(proposal.proposed_budget || 0).toLocaleString('en-IN')}`, margin, yPosition);
        yPosition += 12;
    }
    
    // Officer Approved Budget Details
    if (proposal.approved_budget_details && proposal.approved_budget_details.length > 0) {
        const budgetHeaders = ['Budget Head', 'Players', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
        const coachManagerBudgetHeaders = ['Budget Head', 'Coach/Manager', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
        
        // Filter approved budget details by section
        const approvedAthleteBudgetDetails = proposal.approved_budget_details.filter(detail => 
            !detail.section || detail.section === 'athlete'
        );
        const approvedCoachManagerBudgetDetails = proposal.approved_budget_details.filter(detail => 
            detail.section === 'coach_manager'
        );
        
        // Approved Athlete Budget Section
        if (approvedAthleteBudgetDetails.length > 0) {
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processText(doc, 'Approved Athlete Budget Details', yPosition, margin, contentWidth, pageHeight);
            
            const approvedAthleteBudgetData = approvedAthleteBudgetDetails.map(item => [
                item.budget_head || 'N/A',
                item.total_players || 0,
                item.total_days || 0,
                item.currency || 'INR',
                'Rs ' + parseFloat(item.rate_per_day || 0).toLocaleString('en-IN'),
                parseFloat(item.conversion_rate || 1).toFixed(2),
                'Rs ' + parseFloat(item.total_amount || 0).toLocaleString('en-IN')
            ]);
            
            doc.autoTable({
                head: [budgetHeaders],
                body: approvedAthleteBudgetData,
                startY: yPosition,
                margin: { left: margin, right: margin },
                styles: { fontSize: 8, cellPadding: 2 },
                headStyles: { fillColor: [0, 123, 255], textColor: [255, 255, 255] },
                theme: 'grid'
            });
            yPosition = doc.lastAutoTable.finalY + 5;
            
            const approvedAthleteTotal = approvedAthleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'bold');
            doc.text(`Approved Athlete Total: Rs ${approvedAthleteTotal.toLocaleString('en-IN')}`, margin, yPosition);
            yPosition += 8;
        }
        
        // Approved Coach/Manager Budget Section
        if (approvedCoachManagerBudgetDetails.length > 0) {
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processText(doc, 'Approved Coach/Manager Budget Details', yPosition, margin, contentWidth, pageHeight);
            
            const approvedCoachManagerBudgetData = approvedCoachManagerBudgetDetails.map(item => [
                item.budget_head || 'N/A',
                item.total_players || 0,
                item.total_days || 0,
                item.currency || 'INR',
                'Rs ' + parseFloat(item.rate_per_day || 0).toLocaleString('en-IN'),
                parseFloat(item.conversion_rate || 1).toFixed(2),
                'Rs ' + parseFloat(item.total_amount || 0).toLocaleString('en-IN')
            ]);
            
            doc.autoTable({
                head: [coachManagerBudgetHeaders],
                body: approvedCoachManagerBudgetData,
                startY: yPosition,
                margin: { left: margin, right: margin },
                styles: { fontSize: 8, cellPadding: 2 },
                headStyles: { fillColor: [40, 167, 69], textColor: [255, 255, 255] },
                theme: 'grid'
            });
            yPosition = doc.lastAutoTable.finalY + 5;
            
            const approvedCoachManagerTotal = approvedCoachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'bold');
            doc.text(`Approved Coach/Manager Total: Rs ${approvedCoachManagerTotal.toLocaleString('en-IN')}`, margin, yPosition);
            yPosition += 8;
        }
        
        // Add total approved budget
        const totalBudget = proposal.approved_budget || 0;
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        doc.text(`Total Approved Budget: Rs ${parseFloat(totalBudget).toLocaleString('en-IN')}`, margin, yPosition);
    }
    
    // Save PDF
    doc.save(`Proposal_Preview_${proposal.proposal_id || 'Unknown'}_${new Date().toISOString().split('T')[0]}.pdf`);
    showToast('Proposal preview downloaded successfully!', 'success', 'Download Complete');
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
        cells.forEach(cell => {
            rowData.push(cell.textContent.trim());
        });
        if (rowData.length > 0) {
            tableData.push(rowData);
        }
    }
    
    // Create table with autoTable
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
            fillColor: [248, 249, 250],
            textColor: [0, 0, 0],
            fontStyle: 'bold',
            fontSize: 9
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

// Helper function to process text with word wrapping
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


</script>
@endsection