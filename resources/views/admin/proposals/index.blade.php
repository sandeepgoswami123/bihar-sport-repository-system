@extends('layouts.admin')
@section('title', 'Proposals')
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
    <!-- Header with Logos and Add Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo1.jpeg') }}" alt="Logo 1" style="width: 60px; height: 60px; object-fit: contain;">
            <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo 2" style="width: 60px; height: 60px; object-fit: contain;">
            <div>
                <h1 class="h3 mb-0" style="color: var(--text-color);">ACTC Proposals</h1>
                <p class="mb-0" style="color: var(--text-muted);">Manage all your proposals</p>
            </div>
        </div>
        <a href="{{ route('admin.proposals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Proposal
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
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-spinner fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">In Progress</h6>
                    <h3 class="mb-0">{{ $stats['in_progress'] }}</h3>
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
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                    <h6 class="card-title mb-2">Rejected Proposals</h6>
                    <h3 class="mb-0">{{ $stats['rejected'] }}</h3>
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
    </div>
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <div class="card-body text-dark text-center">
                    <i class="fas fa-rupee-sign fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">Proposed Amount</h6>
                    <h3 class="mb-0">₹{{ number_format($stats['proposed_amount'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                <div class="card-body text-white text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h6 class="card-title mb-4">Approved Amount</h6>
                    <h3 class="mb-0">₹{{ number_format($stats['approved_amount'], 2) }}</h3>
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
                                        @if($hasOfficerChanges)
                                            <span class="badge bg-info ms-1" title="Modified by Officer">Modified</span>
                                        @endif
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
                                                <small class="text-muted">Proposed Amount: ₹{{ number_format($originalBudget, 2) }}</small><br>
                                                <span style="{{ $budgetColor }}">Approved Amount: ₹{{ number_format($officerBudget, 2) }}</span>
                                                @if(in_array($proposal->status, ['approved', 'rejected']))
                                                    <br><button type="button" class="btn btn-xs btn-outline-info mt-1" onclick="showBudgetDetails({{ $proposal->id }}, {{ $officerProposal->id }})">
                                                        <i class="fas fa-chart-line"></i> Details
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            ₹{{ number_format($proposal->proposed_budget, 2) }}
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
                                                <br><small class="text-success">By Officer</small>
                                                <br><button type="button" class="btn btn-xs btn-outline-success mt-1" onclick="showApprovedComments({{ $proposal->id }})">
                                                    <i class="fas fa-comment"></i> Comments
                                                </button>
                                            @endif
                                        @elseif($proposal->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($proposal->status == 'return')
                                            <span class="badge" style="background-color: #6c757d;">Returned</span>
                                            @if($proposal->return_step)
                                                <br><small class="text-muted">Step {{ $proposal->return_step }}</small>
                                                <br><button type="button" class="btn btn-xs btn-outline-secondary mt-1" onclick="showReturnComments({{ $proposal->id }})">
                                                    <i class="fas fa-comment"></i> Comments
                                                </button>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($proposal->status) }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Actions">
                                        <button type="button" class="btn btn-sm btn-outline-info me-1" onclick="previewProposal({{ $proposal->id }})" title="Preview">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ route('admin.proposals.edit', $proposal->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProposal({{ $proposal->id }})" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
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
                        <i class="fas fa-info-circle"></i> No proposals found. Click "Add New Proposal" to create one.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
    fetch(`/admin/proposals/${id}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const proposal = data.proposal;
            let stakeholdersHtml = '';
            let budgetHtml = '';
            
            // Generate stakeholders table
            if (proposal.stakeholders && proposal.stakeholders.length > 0) {
                stakeholdersHtml = `
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr><th>Type</th><th>Unique ID</th><th>Name</th><th>Scheme</th></tr>
                            </thead>
                            <tbody>
                                ${proposal.stakeholders.map(s => `
                                    <tr>
                                        <td>${s.type}</td>
                                        <td>${s.unique_id}</td>
                                        <td>${s.name}</td>
                                        <td>${s.scheme}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
            } else {
                stakeholdersHtml = '<p class="text-muted">No stakeholders added</p>';
            }
            
            // Generate budget table with sections
            if (proposal.budget_details && proposal.budget_details.length > 0) {
                // Filter budget details by section
                const athleteBudgetDetails = proposal.budget_details.filter(detail => 
                    !detail.section || detail.section === 'athlete'
                );
                const coachManagerBudgetDetails = proposal.budget_details.filter(detail => 
                    detail.section === 'coach_manager'
                );
                
                let athleteBudgetHtml = '';
                let coachManagerBudgetHtml = '';
                
                // Athlete Budget Section
                if (athleteBudgetDetails.length > 0) {
                    athleteBudgetHtml = `
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-running me-2"></i>Athlete Budget Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr><th>Budget Head</th><th>Players</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total</th></tr>
                                        </thead>
                                        <tbody>
                                            ${athleteBudgetDetails.map(b => `
                                                <tr>
                                                    <td>${b.budget_head}</td>
                                                    <td>${b.total_players}</td>
                                                    <td>${b.total_days}</td>
                                                    <td>${b.currency}</td>
                                                    <td>₹${parseFloat(b.rate_per_day).toFixed(2)}</td>
                                                    <td>${parseFloat(b.conversion_rate).toFixed(2)}</td>
                                                    <td>₹${parseFloat(b.total_amount).toFixed(2)}</td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-info">
                                                <th colspan="6" class="text-end">Athlete Total:</th>
                                                <th>₹${athleteBudgetDetails.reduce((sum, b) => sum + parseFloat(b.total_amount), 0).toFixed(2)}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    athleteBudgetHtml = `
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-running me-2"></i>Athlete Budget Details</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">No athlete budget details available</p>
                            </div>
                        </div>
                    `;
                }
                
                // Coach/Manager Budget Section
                if (coachManagerBudgetDetails.length > 0) {
                    coachManagerBudgetHtml = `
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Coach/Manager Budget Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr><th>Budget Head</th><th>Players</th><th>Days</th><th>Currency</th><th>Rate</th><th>Conv. Rate</th><th>Total</th></tr>
                                        </thead>
                                        <tbody>
                                            ${coachManagerBudgetDetails.map(b => `
                                                <tr>
                                                    <td>${b.budget_head}</td>
                                                    <td>${b.total_players}</td>
                                                    <td>${b.total_days}</td>
                                                    <td>${b.currency}</td>
                                                    <td>₹${parseFloat(b.rate_per_day).toFixed(2)}</td>
                                                    <td>${parseFloat(b.conversion_rate).toFixed(2)}</td>
                                                    <td>₹${parseFloat(b.total_amount).toFixed(2)}</td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-info">
                                                <th colspan="6" class="text-end">Coach/Manager Total:</th>
                                                <th>₹${coachManagerBudgetDetails.reduce((sum, b) => sum + parseFloat(b.total_amount), 0).toFixed(2)}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    coachManagerBudgetHtml = `
                        <div class="card mb-3">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Coach/Manager Budget Details</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">No coach/manager budget details available</p>
                            </div>
                        </div>
                    `;
                }
                
                budgetHtml = athleteBudgetHtml + coachManagerBudgetHtml;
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
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr><th width="40%">Start Date</th><td>${proposal.start_date}</td></tr>
                            <tr><th>End Date</th><td>${proposal.end_date}</td></tr>
                            <tr><th>Proposed Budget</th><td><strong>₹${proposal.proposed_budget}</strong></td></tr>
                            <tr><th>Status</th><td><span class="badge bg-${proposal.status.toLowerCase() === 'pending' ? 'warning' : proposal.status.toLowerCase() === 'approved' ? 'success' : proposal.status.toLowerCase() === 'rejected' ? 'danger' : 'info'}">${proposal.status}</span></td></tr>
                            ${proposal.tournament_brochure ? `<tr><th>Brochure</th><td><a href="${proposal.tournament_brochure}" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> View</a></td></tr>` : ''}
                        </table>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6>Stakeholders</h6>
                    ${stakeholdersHtml}
                </div>
                
                <div class="mb-4">
                    <h6>Budget Details</h6>
                    ${budgetHtml}
                </div>
                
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
    
    fetch(`/admin/proposals/${id}`, {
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
    
    fetch(`/admin/proposals/budget-comparison/${proposalId}/${officerProposalId}`)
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
                <td style="${officerItem && officerItem.rate_per_day != originalItem.rate_per_day ? (officerItem.rate_per_day > originalItem.rate_per_day ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">₹${officerItem ? parseFloat(officerItem.rate_per_day).toFixed(2) : parseFloat(originalItem.rate_per_day).toFixed(2)}</td>
                <td style="${officerItem && officerItem.conversion_rate != originalItem.conversion_rate ? (officerItem.conversion_rate > originalItem.conversion_rate ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">${officerItem ? parseFloat(officerItem.conversion_rate).toFixed(2) : parseFloat(originalItem.conversion_rate).toFixed(2)}</td>
                <td style="${officerItem && officerItem.total_amount != originalItem.total_amount ? (officerItem.total_amount > originalItem.total_amount ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : ''}">₹${officerItem ? parseFloat(officerItem.total_amount).toFixed(2) : parseFloat(originalItem.total_amount).toFixed(2)}</td>
            </tr>
        `;
    });
    
    const totalColor = officer.proposed_budget != original.proposed_budget ? (officer.proposed_budget > original.proposed_budget ? 'color: #dc3545; font-weight: bold;' : 'color: #28a745; font-weight: bold;') : '';
    
    html += `
                </tbody>
                <tfoot>
                    <tr class="table-info">
                        <th colspan="7" class="text-end">Total Budget:</th>
                        <th style="${totalColor}">₹${parseFloat(officer.proposed_budget).toFixed(2)}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    
    document.getElementById('budgetDetailsContent').innerHTML = html;
}

function viewOfficerProposal(id) {
    window.open(`/officer/proposals/view/${id}`, '_blank');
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
    
    fetch(`/admin/proposals/${proposalId}/return-comments`, {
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
    
    fetch(`/admin/proposals/${proposalId}`, {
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
</script>
@endsection