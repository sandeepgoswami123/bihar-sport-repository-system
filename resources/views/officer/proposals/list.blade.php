@extends('layouts.officer')
@section('title', 'All Proposals List')
@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo1.jpeg') }}" alt="Logo 1" style="width: 60px; height: 60px; object-fit: contain;">
            <img src="{{ asset('images/bssalogo73.png') }}" alt="Logo 2" style="width: 60px; height: 60px; object-fit: contain;">
            <div>
                <h1 class="h3 mb-0" style="color: var(--text-color);">All Proposals List</h1>
                <p class="mb-0" style="color: var(--text-muted);">Complete list of all proposals in the system</p>
            </div>
        </div>
    </div>



    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h6 class="mb-0" style="color: var(--text-color);"><i class="fas fa-search"></i> Search & Filter</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('officer.proposals.list') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Search by ID, Name, Tournament, Sport..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="return" {{ request('status') == 'return' ? 'selected' : '' }}>Returned</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Sport</label>
                                <select name="sport" class="form-select">
                                    <option value="">All Sports</option>
                                    @foreach($sports as $sport)
                                        <option value="{{ $sport }}" {{ request('sport') == $sport ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $sport)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Proposal Head</label>
                                <select name="proposal_head" class="form-select">
                                    <option value="">All Proposal Heads</option>
                                    @foreach($proposalHeads as $head)
                                        <option value="{{ $head }}" {{ request('proposal_head') == $head ? 'selected' : '' }}>{{ $head }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                    <a href="{{ route('officer.proposals.list') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposals List -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header text-center">
                    <h5 class="mb-0" style="color: var(--text-color);">All Proposals List</h5>
                    @if(request()->hasAny(['search', 'status', 'sport', 'proposal_head']))
                        <small class="text-muted">Showing filtered results ({{ $proposals->total() }} found)</small>
                    @endif
                </div>
                <div class="card-body">
                    @if($proposals->count() > 0)
                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-hover table-sm" style="font-size: 16px; min-width: 1200px;">
                            <thead class="table-dark">
                                <tr>
                                    <th data-label="S.No">S.No</th>
                                    <th data-label="Proposal ID">Proposal ID</th>
                                    <th data-label="Proposal Head">Proposal Head</th>
                                    <th data-label="TOURNAMENT NAME">TOURNAMENT NAME</th>
                                    <th data-label="SPORT">SPORT</th>
                                    <th data-label="CATEGORY">CATEGORY</th>
                                    <th data-label="Start date and end date">Start date and end date</th>
                                    <th data-label="Proposed BUDGET">Proposed BUDGET</th>
                                    <th data-label="STATUS">STATUS</th>
                                    <th data-label="Action">Action</th>
                                    <th data-label="Sanction Downloads">Sanction Downloads</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proposals as $index => $proposal)
                                @php
                                    $officerProposal = $officerProposals->get($proposal->id);
                                    $hasOfficerChanges = $officerProposal !== null;
                                    $budgetChanged = false;
                                    $budgetColor = '';
                                    
                                    if ($hasOfficerChanges) {
                                        $originalBudget = $proposal->proposed_budget;
                                        $officerBudget = $officerProposal->proposed_budget;
                                        
                                        if ($officerBudget > $originalBudget) {
                                            $budgetColor = 'color: #dc3545; font-weight: bold;'; // Red for increase
                                            $budgetChanged = true;
                                        } elseif ($officerBudget < $originalBudget) {
                                            $budgetColor = 'color: #28a745; font-weight: bold;'; // Green for decrease
                                            $budgetChanged = true;
                                        }
                                    }
                                @endphp
                                <tr data-proposal-id="{{ $proposal->id }}" data-return-comments="{{ htmlspecialchars($proposal->return_comments ?? $proposal->officer_remarks ?? '', ENT_QUOTES) }}" {{ $hasOfficerChanges ? 'style=background-color: #f8f9fa;' : '' }}>
                                    <td data-label="S.No">{{ $proposals->firstItem() + $index }}</td>
                                    <td data-label="Proposal ID">
                                        <strong>{{ $proposal->proposal_id }}</strong>
                                    </td>
                                    <td data-label="Proposal Head">{{ $proposal->proposal_head_name ?? 'N/A' }}</td>
                                     <td data-label="TOURNAMENT NAME">{{ $proposal->tournament_name ?? 'N/A' }}</td>
                                    <td data-label="SPORT">{{ $proposal->sport ? ucfirst(str_replace('-', ' ', $proposal->sport)) : 'N/A' }}</td>
                                    <td data-label="CATEGORY">{{ $proposal->category ?? 'N/A' }}</td>
                                    <td data-label="Start date and end date">
                                        @if($proposal->start_date && $proposal->end_date)
                                            {{ $proposal->start_date->format('M d, Y') }} - {{ $proposal->end_date->format('M d, Y') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td data-label="Proposed BUDGET">
                                        @if($hasOfficerChanges && $budgetChanged)
                                            <div>
                                                <small class="text-muted">Proposed Amount: Rs {{ number_format($proposal->proposed_budget, 2) }}</small><br>
                                                <span style="{{ $budgetColor }}">Approved Amount: Rs {{ number_format($officerProposal->proposed_budget, 2) }}</span>
                                               

                                            </div>
                                        @else
                                            @if($proposal->status == 'approved' && $hasOfficerChanges)
                                                Rs {{ number_format($officerProposal->proposed_budget, 2) }}

                                            @else
                                                Rs {{ number_format($proposal->proposed_budget, 2) }}

                                            @endif

                                        @endif
                                    </td>
                                   
                                    <td data-label="STATUS">
                                        @if($proposal->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($proposal->status == 'in_progress')
                                            <span class="badge bg-info">In Progress</span>
                                        @elseif($proposal->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                            @if($hasOfficerChanges && $officerProposal->officer)
                                                <br><small class="text-success">By {{ $officerProposal->officer->name ?? 'Officer' }}</small>
                                            @endif
                                        @elseif($proposal->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($proposal->status == 'return')
                                            <span class="badge" style="background-color: #6c757d;">Returned</span>
                                            <button type="button" class="btn btn-xs btn-outline-warning mt-1" onclick="showReturnComments({{ $proposal->id }})" title="View Return Comments"><i class="fas fa-comment"></i></button>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($proposal->status) }}</span>
                                        @endif
                                        <br><small class="text-muted">Updated: {{ $proposal->updated_at->setTimezone('Asia/Kolkata')->format('M d, Y H:i') }}</small>
                                    </td>
                                    <td data-label="Action">
                                        @if(in_array($proposal->status, ['approved', 'return']))
                                            <button type="button" class="btn btn-sm btn-outline-info" onclick="showProposalDetails({{ $proposal->id }})">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                        @else
                                            <a href="{{ route('officer.proposals.preview', $proposal->id) }}" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        @endif
                                    </td>
                                    <td data-label="Sanction Downloads">
                                        @if($proposal->status == 'approved' && $hasOfficerChanges && $officerProposal->admin_session_content)
                                            <button type="button" class="btn btn-sm btn-success" onclick="downloadSanctionPDF('{{ $proposal->id }}', {{ json_encode($officerProposal->admin_session_content) }})">
                                                <i class="fas fa-download"></i> Download
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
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
                            @if(request()->hasAny(['search', 'status', 'sport', 'proposal_head']))
                                <span class="text-muted">(filtered)</span>
                            @endif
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

@media (max-width: 768px) {
    .table-sm {
        font-size: 12px;
    }
    .btn-sm {
        font-size: 10px;
        padding: 0.2rem 0.4rem;
    }
}
</style>

<script>
function showReturnComments(proposalId) {
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Return Comments</h5>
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
    
    // Try to get return comments from the table row data first
    const proposalRow = document.querySelector(`tr[data-proposal-id="${proposalId}"]`);
    if (proposalRow) {
        const returnComments = proposalRow.dataset.returnComments;
        if (returnComments && returnComments !== 'undefined' && returnComments !== 'null') {
            document.getElementById('returnCommentsContent').innerHTML = `
                <div class="alert alert-warning">
                    <strong>Reason for Return:</strong><br>
                    ${returnComments}
                </div>
            `;
            return;
        }
    }
    
    // Fallback: fetch from officer data endpoint
    fetch(`/officer/proposals/${proposalId}/data`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.proposal) {
            // Check multiple possible fields for return comments
            const returnComments = data.proposal.return_comments || 
                                 data.proposal.officer_remarks || 
                                 data.proposal.comments || 
                                 data.proposal.return_reason ||
                                 'No return comments available';
            
            document.getElementById('returnCommentsContent').innerHTML = `
                <div class="alert alert-warning">
                    <strong>Reason for Return:</strong><br>
                    ${returnComments}
                </div>
            `;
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

function showBudgetComparison(proposalId, officerProposalId) {
    console.log('Showing budget comparison for:', proposalId, officerProposalId);
    
    // Create modal for budget comparison
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Budget Comparison Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="budgetComparisonContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading comparison...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Fetch budget comparison data
    fetch(`/officer/proposals/budget-comparison/${proposalId}/${officerProposalId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Received comparison data:', data);
        if (data.success) {
            displayBudgetComparison(data.original, data.officer);
        } else {
            document.getElementById('budgetComparisonContent').innerHTML = '<div class="alert alert-danger">Failed to load comparison data</div>';
        }
    })
    .catch(error => {
        console.error('Error loading comparison data:', error);
        document.getElementById('budgetComparisonContent').innerHTML = `<div class="alert alert-danger">Error loading comparison data: ${error.message}</div>`;
    });
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

function displayBudgetComparison(original, officer) {
    let html = `
        <div class="row">
            <div class="col-12">
                <h6 class="mb-3">Budget Head Comparison</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Budget Head</th>
                                <th>Players</th>
                                <th>Days</th>
                                <th>Currency</th>
                                <th>Rate</th>
                                <th>Conversion</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
    `;
    
    // Create a map of officer budget details for comparison
    const officerBudgetMap = {};
    if (officer.budget_details_data) {
        officer.budget_details_data.forEach(item => {
            officerBudgetMap[item.budget_head] = item;
        });
    }
    
    // Display original budget details with comparisons
    original.budget_details.forEach(originalItem => {
        const officerItem = officerBudgetMap[originalItem.budget_head];
        
        html += `<tr><td colspan="7" class="table-secondary"><strong>${originalItem.budget_head}</strong></td></tr>`;
        
        // Original row
        html += `
            <tr>
                <td><small class="text-muted">Proposed Amount</small></td>
                <td>${originalItem.total_players}</td>
                <td>${originalItem.total_days}</td>
                <td>${originalItem.currency}</td>
                <td>Rs ${parseFloat(originalItem.rate_per_day).toFixed(2)}</td>
                <td>${parseFloat(originalItem.conversion_rate).toFixed(2)}</td>
                <td>Rs ${parseFloat(originalItem.total_amount).toFixed(2)}</td>
            </tr>
        `;
        
        // Officer row (if exists)
        if (officerItem) {
            const playersColor = getComparisonColor(originalItem.total_players, officerItem.total_players);
            const daysColor = getComparisonColor(originalItem.total_days, officerItem.total_days);
            const rateColor = getComparisonColor(originalItem.rate_per_day, officerItem.rate_per_day);
            const conversionColor = getComparisonColor(originalItem.conversion_rate, officerItem.conversion_rate);
            const totalColor = getComparisonColor(originalItem.total_amount, officerItem.total_amount);
            
            html += `
                <tr>
                    <td><small class="text-success">Approved Amount</small></td>
                    <td style="${playersColor}">${officerItem.total_players}</td>
                    <td style="${daysColor}">${officerItem.total_days}</td>
                    <td>${officerItem.currency}</td>
                    <td style="${rateColor}">Rs ${parseFloat(officerItem.rate_per_day).toFixed(2)}</td>
                    <td style="${conversionColor}">${parseFloat(officerItem.conversion_rate).toFixed(2)}</td>
                    <td style="${totalColor}">Rs ${parseFloat(officerItem.total_amount).toFixed(2)}</td>
                </tr>
            `;
        }
    });
    
    html += `
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h6>Proposed Total Budget</h6>
                                    <h4 class="text-muted">Rs ${parseFloat(original.proposed_budget).toFixed(2)}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h6>Approved Total Budget</h6>
                                    <h4 style="${getComparisonColor(original.proposed_budget, officer.proposed_budget)}">Rs ${parseFloat(officer.proposed_budget).toFixed(2)}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('budgetComparisonContent').innerHTML = html;
}

function getComparisonColor(original, modified) {
    const orig = parseFloat(original);
    const mod = parseFloat(modified);
    
    if (mod > orig) {
        return 'color: #dc3545; font-weight: bold;'; // Red for increase
    } else if (mod < orig) {
        return 'color: #28a745; font-weight: bold;'; // Green for decrease
    }
    return ''; // No change
}

function downloadNSFBudgetPDF(proposalId) {
    console.log('Downloading NSF PDF for proposal:', proposalId);
    
    if (typeof html2pdf === 'undefined') {
        alert('PDF library not loaded. Please refresh the page and try again.');
        return;
    }
    
    fetch(`/officer/proposals/${proposalId}/data`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Received data:', data);
        if (data.success && data.proposal && data.proposal.budget_details) {
            const budgetHtml = generateBudgetTableHTML(data.proposal.budget_details);
            const element = document.createElement('div');
            element.innerHTML = `
                <div style="text-align: center; margin-bottom: 20px;">
                    <h2>NSF Budget Details - ${data.proposal.proposal_id}</h2>
                    <p><strong>Proposal Head:</strong> ${data.proposal.proposal_head_name || 'N/A'}</p>
                    <p><strong>Tournament:</strong> ${data.proposal.tournament_name || 'N/A'}</p>
                </div>
                ${budgetHtml}
            `;
            
            const opt = {
                margin: [0.2, 0.2, 0.2, 0.2],
                filename: `NSF_Budget_${data.proposal.proposal_id}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 1,
                    useCORS: true,
                    allowTaint: true,
                    height: 2000,
                    width: 1400
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait'
                },
                pagebreak: { mode: 'avoid-all' }
            };
            
            html2pdf().set(opt).from(element).save();
        } else {
            alert('No budget data available for this proposal');
        }
    })
    .catch(error => {
        console.error('Error downloading NSF PDF:', error);
        alert('Failed to download NSF PDF: ' + error.message);
    });
}

function downloadOfficerBudgetPDF(proposalId, officerProposalId) {
    console.log('=== STEP 1: Starting Officer PDF Download ===');
    console.log('Proposal ID:', proposalId);
    console.log('Officer Proposal ID:', officerProposalId);
    
    fetch(`/officer/proposals/budget-comparison/${proposalId}/${officerProposalId}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('=== STEP 2: Response received ===');
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('=== STEP 3: Full Data Analysis ===');
        console.log('Complete response:', JSON.stringify(data, null, 2));
        console.log('Data success:', data.success);
        console.log('Has officer data:', !!data.officer);
        
        if (data.officer) {
            console.log('Officer data keys:', Object.keys(data.officer));
            console.log('Has budget_details_data:', !!data.officer.budget_details_data);
            
            if (data.officer.budget_details_data) {
                console.log('=== STEP 4: Budget Details Analysis ===');
                console.log('Budget details type:', typeof data.officer.budget_details_data);
                console.log('Budget details length:', data.officer.budget_details_data.length);
                console.log('First 3 items:', data.officer.budget_details_data.slice(0, 3));
                
                // Count total items and calculate total
                let totalAmount = 0;
                data.officer.budget_details_data.forEach((item, index) => {
                    console.log(`Item ${index + 1}:`, {
                        budget_head: item.budget_head,
                        total_amount: item.total_amount,
                        players: item.total_players,
                        days: item.total_days
                    });
                    totalAmount += parseFloat(item.total_amount || 0);
                });
                console.log('Calculated total amount:', totalAmount);
            }
        }
        
        if (data.success && data.officer && data.officer.budget_details_data) {
            console.log('=== STEP 5: Generating PDF ===');
            
            const budgetHtml = generateOfficerBudgetTableHTML(data.officer.budget_details_data);
            
            const element = document.createElement('div');
            element.innerHTML = `
                <div style="text-align: center; margin-bottom: 20px;">
                    <h2>Officer Approved Budget Details</h2>
                    <p><strong>NSF:</strong> Rs ${parseFloat(data.original.proposed_budget || 0).toLocaleString('en-IN')}</p>
                    <p><strong>Officer:</strong> Rs ${parseFloat(data.officer.proposed_budget || 0).toLocaleString('en-IN')}</p>
                    <p><strong>Total Items:</strong> ${data.officer.budget_details_data.length}</p>
                </div>
                ${budgetHtml}
            `;
            
            console.log('=== STEP 6: Final HTML Preview ===');
            console.log('HTML length:', element.innerHTML.length);
            console.log('First 500 chars:', element.innerHTML.substring(0, 500));
            
            const opt = {
                margin: [0.2, 0.2, 0.2, 0.2],
                filename: `Officer_Budget_${proposalId}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 1,
                    useCORS: true,
                    allowTaint: true,
                    height: 2000,
                    width: 1400
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait'
                },
                pagebreak: { mode: 'avoid-all' }
            };
            
            html2pdf().set(opt).from(element).save();
            console.log('=== STEP 7: PDF Generation Complete ===');
        } else {
            console.error('=== ERROR: Data validation failed ===');
            console.error('Success:', data.success);
            console.error('Officer exists:', !!data.officer);
            console.error('Budget data exists:', !!(data.officer && data.officer.budget_details_data));
            alert('Officer budget data not available');
        }
    })
    .catch(error => {
        console.error('=== ERROR: Request failed ===');
        console.error('Error details:', error);
        alert('Failed to download Officer PDF: ' + error.message);
    });
}

function downloadBudgetExcel(proposalId) {
    console.log('Downloading Excel for proposal:', proposalId);
    
    if (typeof XLSX === 'undefined') {
        alert('Excel library not loaded. Please refresh the page and try again.');
        return;
    }
    
    fetch(`/officer/proposals/${proposalId}/data`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Received data:', data);
        if (data.success && data.proposal && data.proposal.budget_details) {
            const budgetData = data.proposal.budget_details.map((item, index) => ({
                'S.No': index + 1,
                'Budget Head': item.budget_head || 'N/A',
                'Players': item.total_players || 0,
                'Days': item.total_days || 0,
                'Currency': item.currency || 'INR',
                'Rate': parseFloat(item.rate_per_day || 0).toFixed(2),
                'Conversion Rate': parseFloat(item.conversion_rate || 1).toFixed(2),
                'Total Amount': parseFloat(item.total_amount || 0).toFixed(2)
            }));
            
            const ws = XLSX.utils.json_to_sheet(budgetData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Budget Details');
            XLSX.writeFile(wb, `Budget_${data.proposal.proposal_id}.xlsx`);
        } else {
            alert('No budget data available for this proposal');
        }
    })
    .catch(error => {
        console.error('Error downloading Excel:', error);
        alert('Failed to download Excel: ' + error.message);
    });
}

function generateBudgetTableHTML(budgetDetails) {
    // Calculate optimal rows per page to prevent cutting
    const maxRowsPerPage = 15;
    let html = `
        <table class="budget-table-optimized" style="width: 100%; border-collapse: collapse; border: 2px solid #333; font-size: 10px; margin: 6px 0; page-break-inside: avoid;">
            <thead>
                <tr style="background-color: #28a745; color: white; height: 25px; page-break-inside: avoid;">
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 5%; text-align: center; font-weight: bold;">S.No</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 30%; text-align: center; font-weight: bold;">Budget Head</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 8%; text-align: center; font-weight: bold;">Players</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 7%; text-align: center; font-weight: bold;">Days</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 8%; text-align: center; font-weight: bold;">Currency</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 12%; text-align: center; font-weight: bold;">Rate/Day</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 10%; text-align: center; font-weight: bold;">Conv.Rate</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 20%; text-align: center; font-weight: bold;">Total Amount</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    let grandTotal = 0;
    budgetDetails.forEach((item, index) => {
        grandTotal += parseFloat(item.total_amount);
        
        // Add page break every maxRowsPerPage rows
        const pageBreakClass = (index > 0 && index % maxRowsPerPage === 0) ? 'page-break-before: always;' : '';
        
        html += `
            <tr style="page-break-inside: avoid; height: 20px; ${pageBreakClass} ${index % 2 === 0 ? 'background-color: #f9f9f9;' : ''}">
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${index + 1}</td>
                <td style="border: 1px solid #333; padding: 2px; font-size: 9px; word-wrap: break-word; line-height: 1.1; vertical-align: middle; max-width: 120px;">${item.budget_head}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${item.total_players}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${item.total_days}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${item.currency}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: right; font-size: 9px; vertical-align: middle;">Rs ${parseFloat(item.rate_per_day).toLocaleString('en-IN')}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${parseFloat(item.conversion_rate).toFixed(2)}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: right; font-size: 9px; font-weight: bold; color: #28a745; vertical-align: middle;">Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
            </tr>
        `;
    });
    
    html += `
            </tbody>
            <tfoot>
                <tr style="background-color: #28a745; color: white; font-weight: bold; page-break-inside: avoid; height: 25px;">
                    <td colspan="7" style="border: 2px solid #333; padding: 3px; text-align: right; font-size: 10px; font-weight: bold;">GRAND TOTAL:</td>
                    <td style="border: 2px solid #333; padding: 3px; text-align: right; font-size: 10px; font-weight: bold;">Rs ${grandTotal.toLocaleString('en-IN')}</td>
                </tr>
            </tfoot>
        </table>
    `;
    
    return html;
}

function generateOfficerBudgetTableHTML(budgetDetails) {
    // Calculate optimal rows per page to prevent cutting
    const maxRowsPerPage = 15;
    let html = `
        <table class="officer-budget-table-optimized" style="width: 100%; border-collapse: collapse; border: 2px solid #333; font-size: 10px; margin: 6px 0; page-break-inside: avoid;">
            <thead>
                <tr style="background-color: #007bff; color: white; height: 25px; page-break-inside: avoid;">
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 5%; text-align: center; font-weight: bold;">S.No</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 30%; text-align: center; font-weight: bold;">Budget Head</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 8%; text-align: center; font-weight: bold;">Players</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 7%; text-align: center; font-weight: bold;">Days</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 8%; text-align: center; font-weight: bold;">Currency</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 12%; text-align: center; font-weight: bold;">Rate/Day</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 10%; text-align: center; font-weight: bold;">Conv.Rate</th>
                    <th style="border: 1px solid #333; padding: 3px; font-size: 9px; width: 20%; text-align: center; font-weight: bold;">Approved Amount</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    let grandTotal = 0;
    budgetDetails.forEach((item, index) => {
        grandTotal += parseFloat(item.total_amount);
        
        // Add page break every maxRowsPerPage rows
        const pageBreakClass = (index > 0 && index % maxRowsPerPage === 0) ? 'page-break-before: always;' : '';
        
        html += `
            <tr style="page-break-inside: avoid; height: 20px; ${pageBreakClass} ${index % 2 === 0 ? 'background-color: #f0f8ff;' : ''}">
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${index + 1}</td>
                <td style="border: 1px solid #333; padding: 2px; font-size: 9px; word-wrap: break-word; line-height: 1.1; vertical-align: middle; max-width: 120px;">${item.budget_head}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${item.total_players}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${item.total_days}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${item.currency}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: right; font-size: 9px; vertical-align: middle;">Rs ${parseFloat(item.rate_per_day).toLocaleString('en-IN')}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: center; font-size: 9px; vertical-align: middle;">${parseFloat(item.conversion_rate).toFixed(2)}</td>
                <td style="border: 1px solid #333; padding: 2px; text-align: right; font-size: 9px; font-weight: bold; color: #007bff; vertical-align: middle;">Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
            </tr>
        `;
    });
    
    html += `
            </tbody>
            <tfoot>
                <tr style="background-color: #007bff; color: white; font-weight: bold; page-break-inside: avoid; height: 25px;">
                    <td colspan="7" style="border: 2px solid #333; padding: 3px; text-align: right; font-size: 10px; font-weight: bold;">TOTAL APPROVED:</td>
                    <td style="border: 2px solid #333; padding: 3px; text-align: right; font-size: 10px; font-weight: bold;">Rs ${grandTotal.toLocaleString('en-IN')}</td>
                </tr>
            </tfoot>
        </table>
    `;
    
    return html;
}

function showProposalDetails(proposalId) {
    console.log('Showing proposal details for:', proposalId);
    
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Proposal Details</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-success" onclick="downloadProposalPDF()">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body" id="proposalDetailsContent">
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
    
    fetch(`/officer/proposals/${proposalId}/data`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.proposal) {
            currentProposalData = data.proposal;
            displayProposalDetails(data.proposal);
        } else {
            document.getElementById('proposalDetailsContent').innerHTML = '<div class="alert alert-danger">Failed to load proposal details</div>';
        }
    })
    .catch(error => {
        console.error('Error loading proposal details:', error);
        document.getElementById('proposalDetailsContent').innerHTML = `<div class="alert alert-danger">Error loading proposal details: ${error.message}</div>`;
    });
    
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

function displayProposalDetails(proposal) {
    let html = `
        <div class="row">
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header"><h6 class="mb-0">Step 1: Basic Information</h6></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr><th width="40%">Proposal ID:</th><td>${proposal.proposal_id || 'N/A'}</td></tr>
                                    <tr><th>Proposal Head:</th><td>${proposal.proposal_head_name || 'N/A'}</td></tr>
                                    <tr><th>Tournament:</th><td>${proposal.tournament_name || 'N/A'}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr><th width="40%">Sport:</th><td>${proposal.sport || 'N/A'}</td></tr>
                                    <tr><th>Category:</th><td>${proposal.category || 'N/A'}</td></tr>
                                    <tr><th>Status:</th><td><span class="badge bg-${proposal.status === 'approved' ? 'success' : 'warning'}">${proposal.status || 'N/A'}</span></td></tr>
                                </table>
                            </div>
                        </div>
                        ${proposal.venue ? `
                        <div class="row mt-2">
                            <div class="col-12">
                                <table class="table table-sm">
                                    <tr><th width="20%">Venue:</th><td>${proposal.venue}</td></tr>
                                </table>
                            </div>
                        </div>
                        ` : ''}
                        ${proposal.kit_details && proposal.kit_details.length > 0 ? `
                        <div class="row mt-2">
                            <div class="col-12">
                                <h6 class="text-primary"><i class="fas fa-tshirt me-2"></i>Kit & Equipment Details</h6>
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
                        </div>
                        ` : ''}
                        <div class="row">
                            <div class="col-md-6">
                        </div>
                        ${proposal.events && Array.isArray(proposal.events) && proposal.events.length > 0 ? `
                        <div class="mt-3">
                            <h6>Tournament Events</h6>
                            <div class="d-flex flex-wrap gap-2">
                                ${proposal.events.map(event => `<span class="badge bg-primary">${event}</span>`).join('')}
                            </div>
                        </div>
                        ` : '<div class="mt-3"><h6>Tournament Events</h6><p class="text-muted">No events mapped for this tournament</p></div>'}
                        ${proposal.step1_comments ? `
                        <div class="mt-3">
                            <div class="alert alert-secondary">
                                <strong>Tournament Details Comments:</strong> ${proposal.step1_comments}
                            </div>
                        </div>
                        ` : ''}
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-header"><h6 class="mb-0">Step 2: Stakeholders Information</h6></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">Stakeholders ${(proposal.officer_data && proposal.officer_data.stakeholders_data && proposal.officer_data.stakeholders_data.length > 0) ? '(Officer Approved)' : '(Original)'}</h6>
                                    </div>
                                    <div class="card-body">
    `;
    
    // Show officer approved stakeholders if available, otherwise show original stakeholders
    const stakeholdersToShow = (proposal.officer_data && proposal.officer_data.stakeholders_data && proposal.officer_data.stakeholders_data.length > 0) 
        ? proposal.officer_data.stakeholders_data 
        : proposal.stakeholders;
    
    if (stakeholdersToShow && stakeholdersToShow.length > 0) {
        html += `
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th>Type</th>
                                                        <th>Name</th>
                                                        <th>Unique ID</th>
                                                        <th>Scheme</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
        `;
        
        // Display stakeholders based on data structure
        if (proposal.officer_data && proposal.officer_data.stakeholders_data && proposal.officer_data.stakeholders_data.length > 0) {
            // Officer approved stakeholders
            proposal.officer_data.stakeholders_data.forEach(stakeholder => {
                const stakeholderType = stakeholder.type === 'scientist' ? 'manager' : stakeholder.type;
                const schemeDisplay = stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government';
                
                // Find matching athlete from original stakeholders
                const matchingStakeholder = proposal.stakeholders.find(s => s.athlete_id == stakeholder.athlete_id);
                const athleteData = matchingStakeholder ? matchingStakeholder.athlete : null;
                
                html += `
                    <tr>
                        <td><span class="badge bg-info">${stakeholderType.charAt(0).toUpperCase() + stakeholderType.slice(1)}</span></td>
                        <td>${athleteData ? athleteData.name : 'N/A'}</td>
                        <td><strong>${athleteData ? athleteData.unique_id : 'N/A'}</strong></td>
                        <td><span class="badge ${stakeholder.scheme === 'cost_to_government' ? 'bg-success' : 'bg-warning'}">${schemeDisplay}</span></td>
                    </tr>
                `;
            });
        } else {
            // Original stakeholders
            proposal.stakeholders.forEach(stakeholder => {
                const stakeholderType = stakeholder.stakeholder_type === 'scientist' ? 'manager' : stakeholder.stakeholder_type;
                const schemeDisplay = stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government';
                const athleteData = stakeholder.athlete;
                
                html += `
                    <tr>
                        <td><span class="badge bg-secondary">${stakeholderType.charAt(0).toUpperCase() + stakeholderType.slice(1)}</span></td>
                        <td>${athleteData ? athleteData.name : 'N/A'}</td>
                        <td><strong>${athleteData ? athleteData.unique_id : 'N/A'}</strong></td>
                        <td><span class="badge ${stakeholder.scheme === 'cost_to_government' ? 'bg-success' : 'bg-warning'}">${schemeDisplay}</span></td>
                    </tr>
                `;
            });
        }
        
        html += `
                                                </tbody>
                                            </table>
                                        </div>
        `;
    } else {
        html += `<div class="alert alert-info"><i class="fas fa-info-circle"></i> No stakeholders available.</div>`;
    }
    
    html += `
                                    </div>
                                </div>
                            </div>
                        </div>
    `;
    
    html += `
                        ${proposal.step2_comments ? `
                        <div class="mt-3">
                            <div class="alert alert-secondary">
                                <strong>Stakeholder Details Comments:</strong> ${proposal.step2_comments}
                            </div>
                        </div>
                        ` : ''}
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-header"><h6 class="mb-0">Step 3: Budget Details</h6></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">Proposed Budget</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2"><strong>Total: Rs ${parseFloat(proposal.proposed_budget || 0).toLocaleString('en-IN')}</strong></div>
    `;
    
    if (proposal.budget_details && proposal.budget_details.length > 0) {
        // Filter budget details by section
        const athleteBudgetDetails = proposal.budget_details.filter(detail => 
            !detail.section || detail.section === 'athlete'
        );
        const coachManagerBudgetDetails = proposal.budget_details.filter(detail => 
            detail.section === 'coach_manager'
        );
        
        // Athlete Budget Section
        if (athleteBudgetDetails.length > 0) {
            html += `
                                        <div class="card mb-3">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="mb-0"><i class="fas fa-running me-2"></i>Athlete Budget Details</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Budget Head</th>
                                                                <th>Players</th>
                                                                <th>Days</th>
                                                                <th>Currency</th>
                                                                <th>Rate (per day)</th>
                                                                <th>Conv. Rate</th>
                                                                <th>Total Amount (Rs )</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
            `;
            
            athleteBudgetDetails.forEach(item => {
                html += `
                    <tr>
                        <td>${item.budget_head || 'N/A'}</td>
                        <td>${item.total_players || 0}</td>
                        <td>${item.total_days || 0}</td>
                        <td>${item.currency || 'INR'}</td>
                        <td>Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                        <td>${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                        <td>Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                    </tr>
                `;
            });
            
            html += `
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="table-info">
                                                                <th colspan="6" class="text-end">Athlete Total:</th>
                                                                <th>Rs ${athleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0).toLocaleString('en-IN')}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
            `;
        }
        
        // Coach/Manager Budget Section
        if (coachManagerBudgetDetails.length > 0) {
            html += `
                                        <div class="card mb-3">
                                            <div class="card-header bg-success text-white">
                                                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Coach/Manager Budget Details</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Budget Head</th>
                                                                <th>Coach/Manager</th>
                                                                <th>Days</th>
                                                                <th>Currency</th>
                                                                <th>Rate (per day)</th>
                                                                <th>Conv. Rate</th>
                                                                <th>Total Amount (Rs )</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
            `;
            
            coachManagerBudgetDetails.forEach(item => {
                html += `
                    <tr>
                        <td>${item.budget_head || 'N/A'}</td>
                        <td>${item.total_players || 0}</td>
                        <td>${item.total_days || 0}</td>
                        <td>${item.currency || 'INR'}</td>
                        <td>Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                        <td>${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                        <td>Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                    </tr>
                `;
            });
            
            html += `
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="table-info">
                                                                <th colspan="6" class="text-end">Coach/Manager Total:</th>
                                                                <th>Rs ${coachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0).toLocaleString('en-IN')}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
            `;
        }
        
        // If no budget details in either section
        if (athleteBudgetDetails.length === 0 && coachManagerBudgetDetails.length === 0) {
            html += `<div class="alert alert-info"><i class="fas fa-info-circle"></i> No budget details available.</div>`;
        }
    } else {
        html += `<div class="alert alert-info"><i class="fas fa-info-circle"></i> No budget details available.</div>`;
    }
    
    html += `
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
    `;
    
    if (proposal.officer_data && proposal.officer_data.budget_details_data) {
        // Filter officer budget details by section
        const officerAthleteBudgetDetails = proposal.officer_data.budget_details_data.filter(detail => 
            !detail.section || detail.section === 'athlete'
        );
        const officerCoachManagerBudgetDetails = proposal.officer_data.budget_details_data.filter(detail => 
            detail.section === 'coach_manager'
        );
        
        html += `<div class="mb-2"><strong>Total Approved: Rs ${parseFloat(proposal.officer_data.approved_budget || 0).toLocaleString('en-IN')}</strong></div>`;
        
        // Officer Athlete Budget Section
        if (officerAthleteBudgetDetails.length > 0) {
            html += `
                                <div class="card border-primary mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="fas fa-running me-2"></i>Officer Approved - Athlete Budget</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Budget Head</th>
                                                        <th>Players</th>
                                                        <th>Days</th>
                                                        <th>Currency</th>
                                                        <th>Rate (per day)</th>
                                                        <th>Conv. Rate</th>
                                                        <th>Total Amount (Rs )</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
            `;
            
            officerAthleteBudgetDetails.forEach(item => {
                html += `
                    <tr>
                        <td>${item.budget_head || 'N/A'}</td>
                        <td>${item.total_players || 0}</td>
                        <td>${item.total_days || 0}</td>
                        <td>${item.currency || 'INR'}</td>
                        <td>Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                        <td>${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                        <td>Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                    </tr>
                `;
            });
            
            html += `
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-info">
                                                        <th colspan="6" class="text-end">Officer Athlete Total:</th>
                                                        <th>Rs ${officerAthleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0).toLocaleString('en-IN')}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
            `;
        }
        
        // Officer Coach/Manager Budget Section
        if (officerCoachManagerBudgetDetails.length > 0) {
            html += `
                                <div class="card border-primary mb-3">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="fas fa-users me-2"></i>Officer Approved - Coach/Manager Budget</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Budget Head</th>
                                                        <th>Coach/Manager</th>
                                                        <th>Days</th>
                                                        <th>Currency</th>
                                                        <th>Rate (per day)</th>
                                                        <th>Conv. Rate</th>
                                                        <th>Total Amount (Rs )</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
            `;
            
            officerCoachManagerBudgetDetails.forEach(item => {
                html += `
                    <tr>
                        <td>${item.budget_head || 'N/A'}</td>
                        <td>${item.total_players || 0}</td>
                        <td>${item.total_days || 0}</td>
                        <td>${item.currency || 'INR'}</td>
                        <td>Rs ${parseFloat(item.rate_per_day || 0).toLocaleString('en-IN')}</td>
                        <td>${parseFloat(item.conversion_rate || 1).toFixed(2)}</td>
                        <td>Rs ${parseFloat(item.total_amount || 0).toLocaleString('en-IN')}</td>
                    </tr>
                `;
            });
            
            html += `
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-info">
                                                        <th colspan="6" class="text-end">Officer Coach/Manager Total:</th>
                                                        <th>Rs ${officerCoachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0).toLocaleString('en-IN')}</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
            `;
        }
        
        // If no budget details in either section
        if (officerAthleteBudgetDetails.length === 0 && officerCoachManagerBudgetDetails.length === 0) {
            html += `<div class="alert alert-info"><i class="fas fa-info-circle"></i> No approved budget available.</div>`;
        }
    } else {
        html += `<div class="alert alert-info"><i class="fas fa-info-circle"></i> No approved budget available.</div>`;
    }
    
    html += `
                            </div>
                        </div>
                        ${proposal.step3_comments ? `
                        <div class="mt-3">
                            <div class="alert alert-secondary">
                                <strong>Budget Details Comments:</strong> ${proposal.step3_comments}
                            </div>
                        </div>
                        ` : ''}
                        ${proposal.budget_comments ? `
                        <div class="mt-3">
                            <div class="alert alert-secondary">
                                <strong>Budget Comments:</strong> ${proposal.budget_comments}
                            </div>
                        </div>
                        ` : ''}
                    </div>
                </div>
    `;
    
    if (proposal.officer_data && proposal.officer_data.officer_remarks) {
        html += `
                <div class="card mb-3">
                    <div class="card-header bg-success text-white"><h6 class="mb-0">Officer Remarks</h6></div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            ${proposal.officer_data.officer_remarks || 'No officer remarks available'}
                        </div>
                    </div>
                </div>
        `;
    }
    
    html += `
            </div>
        </div>
    `;
    
    document.getElementById('proposalDetailsContent').innerHTML = html;
}

let currentProposalData = null;

function downloadProposalPDF() {
    if (!currentProposalData) {
        alert('No proposal data available for download');
        return;
    }
    
    if (typeof window.jspdf === 'undefined' && typeof jsPDF === 'undefined') {
        alert('PDF library not loaded. Please refresh the page and try again.');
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
    doc.text('PROPOSAL DETAILS DOCUMENT', pageWidth / 2, yPosition, { align: 'center' });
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
    yPosition = processOfficerText(doc, 'Step 1: Basic Information', yPosition, margin, contentWidth, pageHeight);
    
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
        yPosition = processOfficerText(doc, 'Kit & Equipment Details:', yPosition, margin, contentWidth, pageHeight);
        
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
    const stakeholdersForPDF = (proposal.officer_data && proposal.officer_data.stakeholders_data && proposal.officer_data.stakeholders_data.length > 0) 
        ? proposal.officer_data.stakeholders_data 
        : proposal.stakeholders;
    
    if (stakeholdersForPDF && stakeholdersForPDF.length > 0) {
        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        yPosition = processOfficerText(doc, 'Step 2: Stakeholders', yPosition, margin, contentWidth, pageHeight);
        
        const stakeholderHeaders = ['Type', 'Name', 'Unique ID', 'Scheme'];
        let stakeholderData = [];
        
        if (proposal.officer_data && proposal.officer_data.stakeholders_data && proposal.officer_data.stakeholders_data.length > 0) {
            // Officer approved stakeholders
            stakeholderData = proposal.officer_data.stakeholders_data.map(stakeholder => {
                const stakeholderType = stakeholder.type === 'scientist' ? 'manager' : stakeholder.type;
                const matchingStakeholder = proposal.stakeholders.find(s => s.athlete_id == stakeholder.athlete_id);
                const athleteData = matchingStakeholder ? matchingStakeholder.athlete : null;
                const schemeDisplay = stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government';
                
                return [
                    stakeholderType.charAt(0).toUpperCase() + stakeholderType.slice(1),
                    athleteData ? athleteData.name : 'N/A',
                    athleteData ? athleteData.unique_id : 'N/A',
                    schemeDisplay
                ];
            });
        } else {
            // Original stakeholders
            stakeholderData = proposal.stakeholders.map(stakeholder => {
                const stakeholderType = stakeholder.stakeholder_type === 'scientist' ? 'manager' : stakeholder.stakeholder_type;
                const athleteData = stakeholder.athlete;
                const schemeDisplay = stakeholder.scheme === 'cost_to_government' ? 'Cost to Government' : 'No Cost to Government';
                
                return [
                    stakeholderType.charAt(0).toUpperCase() + stakeholderType.slice(1),
                    athleteData ? athleteData.name : 'N/A',
                    athleteData ? athleteData.unique_id : 'N/A',
                    schemeDisplay
                ];
            });
        }
        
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
    yPosition = processOfficerText(doc, 'Step 3: Budget Details', yPosition, margin, contentWidth, pageHeight);
    
    // Original Proposed Budget Details
    if (proposal.budget_details && proposal.budget_details.length > 0) {
        const budgetHeaders = ['Budget Head', 'Players', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
        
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
            yPosition = processOfficerText(doc, 'Proposed Athlete Budget Details', yPosition, margin, contentWidth, pageHeight);
            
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
            const coachManagerBudgetHeaders = ['Budget Head', 'Coach/Manager', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
            
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processOfficerText(doc, 'Proposed Coach/Manager Budget Details', yPosition, margin, contentWidth, pageHeight);
            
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
    if (proposal.officer_data && proposal.officer_data.budget_details_data) {
        
        const budgetHeaders = ['Budget Head', 'Players', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
        
        // Filter budget details by section
        const athleteBudgetDetails = proposal.officer_data.budget_details_data.filter(detail => 
            !detail.section || detail.section === 'athlete'
        );
        const coachManagerBudgetDetails = proposal.officer_data.budget_details_data.filter(detail => 
            detail.section === 'coach_manager'
        );
        
        // Athlete Budget Section
        if (athleteBudgetDetails.length > 0) {
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processOfficerText(doc, 'Athlete Budget Details', yPosition, margin, contentWidth, pageHeight);
            
            const athleteBudgetData = athleteBudgetDetails.map(item => [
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
                body: athleteBudgetData,
                startY: yPosition,
                margin: { left: margin, right: margin },
                styles: { fontSize: 8, cellPadding: 2 },
                headStyles: { fillColor: [0, 123, 255], textColor: [255, 255, 255] },
                theme: 'grid'
            });
            yPosition = doc.lastAutoTable.finalY + 5;
            
            const athleteTotal = athleteBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'bold');
            doc.text(`Athlete Total: Rs ${athleteTotal.toLocaleString('en-IN')}`, margin, yPosition);
            yPosition += 8;
        }
        
        // Coach/Manager Budget Section
        if (coachManagerBudgetDetails.length > 0) {
            const coachManagerBudgetHeaders = ['Budget Head', 'Coach/Manager', 'Days', 'Currency', 'Rate/Day', 'Conv.Rate', 'Total Amount'];
            
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            yPosition = processOfficerText(doc, 'Coach/Manager Budget Details', yPosition, margin, contentWidth, pageHeight);
            
            const coachManagerBudgetData = coachManagerBudgetDetails.map(item => [
                item.budget_head || 'N/A',
                item.total_players || 0,
                item.total_days || 0,
                item.currency || 'INR',
                'Rs' + parseFloat(item.rate_per_day || 0).toLocaleString('en-IN'),
                parseFloat(item.conversion_rate || 1).toFixed(2),
                'Rs' + parseFloat(item.total_amount || 0).toLocaleString('en-IN')
            ]);
            
            doc.autoTable({
                head: [coachManagerBudgetHeaders],
                body: coachManagerBudgetData,
                startY: yPosition,
                margin: { left: margin, right: margin },
                styles: { fontSize: 8, cellPadding: 2 },
                headStyles: { fillColor: [40, 167, 69], textColor: [255, 255, 255] },
                theme: 'grid'
            });
            yPosition = doc.lastAutoTable.finalY + 5;
            
            const coachManagerTotal = coachManagerBudgetDetails.reduce((sum, item) => sum + parseFloat(item.total_amount || 0), 0);
            doc.setFontSize(9);
            doc.setFont('helvetica', 'bold');
            doc.text(`Coach/Manager Total: Rs ${coachManagerTotal.toLocaleString('en-IN')}`, margin, yPosition);
            yPosition += 8;
        }
        
        // Add total approved budget
        const totalBudget = proposal.officer_data.approved_budget || proposal.officer_data.proposed_budget || 0;
        doc.setFontSize(10);
        doc.setFont('helvetica', 'bold');
        doc.text(`Total Approved Budget: Rs ${parseFloat(totalBudget).toLocaleString('en-IN')}`, margin, yPosition);
    }
    
    // Save PDF
    doc.save(`Proposal_Details_${proposal.proposal_id || 'Unknown'}_${new Date().toISOString().split('T')[0]}.pdf`);
    console.log('PDF downloaded successfully');
}



// Helper function to process text for officer
function processOfficerText(doc, text, yPosition, margin, contentWidth, pageHeight) {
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



function downloadSanctionPDF(proposalId, adminSessionContent) {
    if (typeof window.jspdf === 'undefined') {
        alert('PDF library not loaded. Please refresh the page and try again.');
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
        logoImg.src = `${window.location.origin}/images/bssalogo73.png`;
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
    doc.text(`Proposal ID: ${proposalId}`, margin + 5, yPosition + 11);
    doc.text(`Generated: ${new Date().toLocaleDateString('en-IN')} at ${new Date().toLocaleTimeString('en-IN')}`, margin + 5, yPosition + 16);
    doc.text(`Status: APPROVED`, pageWidth - margin - 40, yPosition + 11);
    
    yPosition += 30;
    
    // Get admin content and clean it
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = adminSessionContent;
    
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
    doc.save(`BSA_Admin_Sanction_${proposalId}_${new Date().toISOString().split('T')[0]}.pdf`);
    
    // Helper functions for processing content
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
                        const totalMatch = cellText.match(/Rs \s*([\d,]+(?:\.\d{2})?)|Total:\s*Rs \s*([\d,]+(?:\.\d{2})?)/); 
                        if (totalMatch) {
                            const amount = parseFloat((totalMatch[1] || totalMatch[2]).replace(/,/g, ''));
                            cellText = `Rs ${amount.toLocaleString('en-IN')}`;
                        } else {
                            // Extract from any cell that has the total
                            const anyTotal = Array.from(cells).find(c => c.textContent.includes('Rs '));
                            if (anyTotal) {
                                const match = anyTotal.textContent.match(/Rs \s*([\d,]+(?:\.\d{2})?)/); 
                                if (match) {
                                    const amount = parseFloat(match[1].replace(/,/g, ''));
                                    cellText = `Rs ${amount.toLocaleString('en-IN')}`;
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
                        const amountMatch = cellText.match(/Rs \s*([\d,]+(?:\.\d{2})?)/); 
                        if (amountMatch) {
                            const amount = parseFloat(amountMatch[1].replace(/,/g, ''));
                            cellText = `Rs ${amount.toLocaleString('en-IN')}`;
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
}


</script>

<!-- PDF Generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<!-- Excel Generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endsection