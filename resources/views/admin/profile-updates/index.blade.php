@extends('layouts.admin')

@section('content')
<style>
.accordion-item {
    border: 1px solid #d1d5db;
    margin-bottom: 0.5rem;
    background: var(--card-bg);
    overflow: hidden;
    transition: all 0.2s ease;
}
[data-theme="dark"] .accordion-item {
    border-color: #374151;
}
.accordion-item:hover {
    border-color: #9ca3af;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.accordion-header {
    padding: 0;
    margin: 0;
}
.accordion-button-custom {
    width: 100%;
    padding: 0.875rem 1rem;
    background: #f9fafb;
    border: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    transition: background 0.2s ease;
    text-align: left;
}
[data-theme="dark"] .accordion-button-custom {
    background: #1f2937;
}
.accordion-button-custom:hover {
    background: #f3f4f6;
}
[data-theme="dark"] .accordion-button-custom:hover {
    background: #374151;
}
.accordion-button-custom.collapsed .accordion-icon {
    transform: rotate(0deg);
}
.accordion-button-custom:not(.collapsed) {
    background: #e5e7eb;
}
[data-theme="dark"] .accordion-button-custom:not(.collapsed) {
    background: #374151;
}
.accordion-button-custom:not(.collapsed) .accordion-icon {
    transform: rotate(180deg);
}
.accordion-icon {
    transition: transform 0.2s ease;
    font-size: 1rem;
    color: #6b7280;
}
.athlete-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex: 1;
}
.athlete-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    font-weight: 600;
    color: white;
    flex-shrink: 0;
}
.athlete-details h6 {
    margin: 0 0 0.125rem 0;
    font-weight: 600;
    color: var(--text-color);
    font-size: 0.9375rem;
}
.athlete-meta {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
    font-size: 0.75rem;
    color: #6b7280;
}
.accordion-badges {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    flex-shrink: 0;
}
.accordion-collapse {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}
.accordion-collapse.show {
    max-height: 5000px;
}
.accordion-body {
    padding: 0;
    border-top: 1px solid #e5e7eb;
}
[data-theme="dark"] .accordion-body {
    border-top-color: #374151;
}
.update-section {
    border-bottom: 1px solid #e5e7eb;
}
[data-theme="dark"] .update-section {
    border-bottom-color: #374151;
}
.update-section:last-child {
    border-bottom: none;
}
.update-section.approved-section {
    opacity: 0.6;
    pointer-events: none;
}
.update-section.approved-section.active {
    opacity: 1;
    pointer-events: auto;
}
.update-header {
    padding: 0.75rem 1rem;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
[data-theme="dark"] .update-header {
    background: #1f2937;
    border-bottom-color: #374151;
}
.field-row {
    padding: 0.875rem 1rem;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
[data-theme="dark"] .field-row {
    border-bottom-color: #374151;
}
.field-row:last-child {
    border-bottom: none;
}
.field-row.approved {
    background: #f0fdf4;
}
[data-theme="dark"] .field-row.approved {
    background: rgba(34, 197, 94, 0.05);
}
.field-row.rejected {
    background: #fef2f2;
}
[data-theme="dark"] .field-row.rejected {
    background: rgba(220, 38, 38, 0.05);
}
.field-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
}
.field-content {
    flex: 1;
    min-width: 0;
}
.field-name {
    font-weight: 600;
    color: var(--text-color);
    font-size: 0.8125rem;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.value-grid {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 0.75rem;
    align-items: center;
}
.value-box {
    padding: 0.5rem 0.625rem;
    border-radius: 4px;
    font-size: 0.8125rem;
    word-break: break-word;
    min-height: 2.5rem;
    display: flex;
    align-items: center;
}
.old-value {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    text-decoration: line-through;
}
[data-theme="dark"] .old-value {
    background: rgba(220, 38, 38, 0.1);
    border-color: rgba(220, 38, 38, 0.3);
    color: #fca5a5;
}
.new-value {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
    font-weight: 500;
}
[data-theme="dark"] .new-value {
    background: rgba(34, 197, 94, 0.1);
    border-color: rgba(34, 197, 94, 0.3);
    color: #86efac;
}
.arrow-separator {
    color: #9ca3af;
    font-size: 1rem;
}
.action-buttons {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
}
@media (max-width: 768px) {
    .action-buttons {
        width: 100%;
    }
}
.btn-action {
    padding: 0.5rem 0.875rem;
    border-radius: 4px;
    border: none;
    font-size: 0.8125rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
}
@media (max-width: 768px) {
    .btn-action {
        flex: 1;
        justify-content: center;
        padding: 0.625rem;
        font-size: 0.75rem;
    }
}
.btn-approve {
    background: #10b981;
    border-color: #10b981;
    color: white;
}
.btn-approve:hover {
    background: #059669;
    border-color: #059669;
}
.btn-reject {
    background: #ef4444;
    border-color: #ef4444;
    color: white;
}
.btn-reject:hover {
    background: #dc2626;
    border-color: #dc2626;
}
.update-actions {
    padding: 0.75rem 1rem;
    background: #f9fafb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
}
[data-theme="dark"] .update-actions {
    background: #1f2937;
}
.stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-card {
    background: var(--card-bg);
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 0.875rem;
}
[data-theme="dark"] .stat-card {
    border-color: #374151;
}
.stat-icon {
    width: 45px;
    height: 45px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}
.stat-content h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: var(--text-color);
}
.stat-content p {
    margin: 0;
    color: #6b7280;
    font-size: 0.8125rem;
}
.empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
}
.empty-state i {
    font-size: 3rem;
    color: #9ca3af;
    margin-bottom: 0.75rem;
}
@media (max-width: 768px) {
    .value-grid {
        grid-template-columns: 1fr;
        gap: 0.5rem;
    }
    .arrow-separator {
        display: none;
    }
    .field-row {
        padding: 0.75rem;
    }
    .action-buttons {
        width: 100%;
    }
    .btn-action {
        flex: 1;
    }
    .athlete-meta {
        font-size: 0.6875rem;
        gap: 0.5rem;
    }
    .accordion-button-custom {
        padding: 0.75rem;
        flex-wrap: wrap;
        position: relative;
    }
    .athlete-info {
        gap: 0.5rem;
        width: 100%;
    }
    .athlete-avatar {
        width: 36px;
        height: 36px;
        font-size: 0.9rem;
    }
    .athlete-details {
        flex: 1;
        min-width: 0;
    }
    .athlete-details h6 {
        font-size: 0.875rem;
        word-break: break-word;
    }
    .accordion-badges {
        flex-wrap: wrap;
        gap: 0.25rem;
        width: 100%;
        justify-content: flex-start;
        margin-top: 0.5rem;
    }
    .accordion-badges .badge {
        font-size: 0.6875rem;
    }
    .accordion-icon {
        position: absolute;
        right: 0.75rem;
        top: 0.75rem;
    }
    .update-header {
        padding: 0.625rem 0.75rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .update-header > div:first-child {
        flex: 1;
        min-width: 0;
    }
    .update-header strong {
        font-size: 0.75rem;
    }
    .update-header .text-muted {
        font-size: 0.6875rem;
        display: block;
        margin-top: 0.125rem;
    }
    .update-actions {
        padding: 0.75rem;
        flex-direction: column;
        gap: 0.75rem;
    }
    .update-actions > div {
        width: 100%;
    }
    .update-actions .d-flex {
        flex-direction: column;
        gap: 0.5rem;
    }
    .update-actions .btn {
        width: 100%;
    }
    .value-box {
        font-size: 0.75rem;
        padding: 0.5rem;
    }
    .field-name {
        font-size: 0.75rem;
        flex-wrap: wrap;
    }
    .field-name .badge {
        font-size: 0.625rem;
    }
    .field-top {
        flex-direction: column;
        gap: 0.75rem;
    }
    .stat-card {
        padding: 0.875rem;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        font-size: 1.125rem;
    }
    .stat-content h3 {
        font-size: 1.25rem;
    }
    .stat-content p {
        font-size: 0.75rem;
    }
}
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"><i class="fas fa-user-edit me-2"></i>Profile Update Requests</h2>
            <p class="text-muted mb-0">Review and manage athlete profile update requests</p>
        </div>
        <div>
            <button type="button" id="bulkDeleteHeaderBtn" class="btn btn-danger" style="display: none;" onclick="bulkDelete()">
                <i class="fas fa-trash me-1"></i>Delete Selected (<span id="selectedCountHeader">0</span>)
            </button>
        </div>
    </div>

    <!-- Statistics -->
    @php
        $allUpdates = \App\Models\AthleteProfileUpdate::all();
        $totalUpdates = $updates->total();
        $pendingCount = $allUpdates->where('status', 'pending')->count();
        $approvedCount = $allUpdates->where('status', 'approved')->count();
        $rejectedCount = $allUpdates->where('status', 'rejected')->count();
    @endphp
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <i class="fas fa-list"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $totalUpdates }}</h3>
                <p>Total Requests</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $pendingCount }}</h3>
                <p>Pending Review</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $approvedCount }}</h3>
                <p>Approved</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $rejectedCount }}</h3>
                <p>Rejected</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4" style="border-radius: 12px;">
        <div class="card-header" style="background: var(--card-bg); border-bottom: 1px solid var(--border-color); border-radius: 12px 12px 0 0;">
            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                @if(\App\Services\AuthService::isSuperAdmin())
                <div class="col-md-4">
                    <label class="form-label fw-bold">State</label>
                    <select name="state_id" class="form-select">
                                <option value="">All States</option>
                                <option value="andhra-pradesh" {{ request('state_id') == 'andhra-pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                <option value="arunachal-pradesh" {{ request('state_id') == 'arunachal-pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                <option value="assam" {{ request('state_id') == 'assam' ? 'selected' : '' }}>Assam</option>
                                <option value="bihar" {{ request('state_id') == 'bihar' ? 'selected' : '' }}>Bihar</option>
                                <option value="chhattisgarh" {{ request('state_id') == 'chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                <option value="goa" {{ request('state_id') == 'goa' ? 'selected' : '' }}>Goa</option>
                                <option value="gujarat" {{ request('state_id') == 'gujarat' ? 'selected' : '' }}>Gujarat</option>
                                <option value="haryana" {{ request('state_id') == 'haryana' ? 'selected' : '' }}>Haryana</option>
                                <option value="himachal-pradesh" {{ request('state_id') == 'himachal-pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                <option value="jharkhand" {{ request('state_id') == 'jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                                <option value="karnataka" {{ request('state_id') == 'karnataka' ? 'selected' : '' }}>Karnataka</option>
                                <option value="kerala" {{ request('state_id') == 'kerala' ? 'selected' : '' }}>Kerala</option>
                                <option value="madhya-pradesh" {{ request('state_id') == 'madhya-pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                                <option value="maharashtra" {{ request('state_id') == 'maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                <option value="manipur" {{ request('state_id') == 'manipur' ? 'selected' : '' }}>Manipur</option>
                                <option value="meghalaya" {{ request('state_id') == 'meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                                <option value="mizoram" {{ request('state_id') == 'mizoram' ? 'selected' : '' }}>Mizoram</option>
                                <option value="nagaland" {{ request('state_id') == 'nagaland' ? 'selected' : '' }}>Nagaland</option>
                                <option value="odisha" {{ request('state_id') == 'odisha' ? 'selected' : '' }}>Odisha</option>
                                <option value="punjab" {{ request('state_id') == 'punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="rajasthan" {{ request('state_id') == 'rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                <option value="sikkim" {{ request('state_id') == 'sikkim' ? 'selected' : '' }}>Sikkim</option>
                                <option value="tamil-nadu" {{ request('state_id') == 'tamil-nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                <option value="telangana" {{ request('state_id') == 'telangana' ? 'selected' : '' }}>Telangana</option>
                                <option value="tripura" {{ request('state_id') == 'tripura' ? 'selected' : '' }}>Tripura</option>
                                <option value="uttar-pradesh" {{ request('state_id') == 'uttar-pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                <option value="uttarakhand" {{ request('state_id') == 'uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                                <option value="west-bengal" {{ request('state_id') == 'west-bengal' ? 'selected' : '' }}>West Bengal</option>
                                <option value="delhi" {{ request('state_id') == 'delhi' ? 'selected' : '' }}>Delhi</option>
                                <option value="jammu-kashmir" {{ request('state_id') == 'jammu-kashmir' ? 'selected' : '' }}>Jammu & Kashmir</option>
                                <option value="ladakh" {{ request('state_id') == 'ladakh' ? 'selected' : '' }}>Ladakh</option>
                                <option value="chandigarh" {{ request('state_id') == 'chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                                <option value="dadra-nagar-haveli" {{ request('state_id') == 'dadra-nagar-haveli' ? 'selected' : '' }}>Dadra & Nagar Haveli</option>
                                <option value="daman-diu" {{ request('state_id') == 'daman-diu' ? 'selected' : '' }}>Daman & Diu</option>
                                <option value="lakshadweep" {{ request('state_id') == 'lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                                <option value="puducherry" {{ request('state_id') == 'puducherry' ? 'selected' : '' }}>Puducherry</option>
                                <option value="andaman-nicobar" {{ request('state_id') == 'andaman-nicobar' ? 'selected' : '' }}>Andaman & Nicobar Islands</option>
                        </select>
                </div>
                @endif
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.profile-updates.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-redo me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="card mb-4" id="bulkActionsCard" style="border-radius: 12px; display: none;">
        <div class="card-header" style="background: var(--card-bg); border-bottom: 1px solid var(--border-color); border-radius: 12px 12px 0 0;">
            <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Bulk Actions</h5>
        </div>
        <div class="card-body">
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-success" onclick="bulkApprove()">
                    <i class="fas fa-check me-1"></i>Approve Selected (<span id="selectedCount">0</span>)
                </button>
                <button type="button" class="btn btn-danger" onclick="bulkDelete()">
                    <i class="fas fa-trash me-1"></i>Delete Selected (<span id="selectedCountDelete">0</span>)
                </button>
            </div>
        </div>
    </div>

    <!-- Profile Updates List -->
    @if($updates->count() > 0)
        <div class="mb-3">
            <x-pagination-controls :paginator="$updates" position="top" />
        </div>
        
        @foreach($updates as $athleteData)
        @php
            $athlete = $athleteData['athlete'];
            $athleteUpdates = $athleteData['updates'];
            $hasPending = $athleteData['has_pending'];
            $totalChanges = $athleteUpdates->sum(function($u) { return count($u->pending_changes); });
            $pendingUpdates = $athleteUpdates->where('status', 'pending');
            $approvedUpdates = $athleteUpdates->where('status', 'approved');
            $rejectedUpdates = $athleteUpdates->where('status', 'rejected');
        @endphp
        <div class="accordion-item">
            <!-- Accordion Header -->
            <div class="accordion-header">
                <button class="accordion-button-custom collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $athlete->id }}" aria-expanded="false">
                    <div class="athlete-info">
                        @if($hasPending)
                            <input type="checkbox" class="form-check-input athlete-checkbox" data-athlete-id="{{ $athlete->id }}" style="width: 18px; height: 18px; cursor: pointer;" onclick="event.stopPropagation();">
                        @endif
                        <div class="athlete-avatar">
                            {{ strtoupper(substr($athlete->name, 0, 1)) }}
                        </div>
                        <div class="athlete-details">
                            <h6>{{ $athlete->name }}</h6>
                            <div class="athlete-meta">
                                <span><i class="fas fa-envelope me-1"></i>{{ $athlete->email }}</span>
                                <span><i class="fas fa-id-badge me-1"></i>{{ $athlete->unique_id }}</span>
                                <span><i class="fas fa-clock me-1"></i>{{ $athleteData['latest_update']->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-badges">
                        @if($pendingUpdates->count() > 0)
                            <span class="badge bg-warning text-dark">{{ $pendingUpdates->count() }} Pending</span>
                        @endif
                        @if($approvedUpdates->count() > 0)
                            <span class="badge bg-success">{{ $approvedUpdates->count() }} Approved</span>
                        @endif
                        @if($rejectedUpdates->count() > 0)
                            <span class="badge bg-danger">{{ $rejectedUpdates->count() }} Rejected</span>
                        @endif
                        <span class="badge bg-info">{{ $totalChanges }} Changes</span>
                        <i class="fas fa-chevron-down accordion-icon"></i>
                    </div>
                </button>
            </div>
            
            <!-- Accordion Body -->
            <div id="collapse{{ $athlete->id }}" class="accordion-collapse collapse">
                <div class="accordion-body">
                    @foreach($athleteUpdates as $update)
                        @if(count($update->pending_changes) > 0)
                            @php
                                $allApproved = true;
                                foreach($update->pending_changes as $field => $change) {
                                    if (!isset($update->approved_fields[$field])) {
                                        $allApproved = false;
                                        break;
                                    }
                                }
                            @endphp
                            <div class="update-section {{ $allApproved ? 'approved-section' : '' }}" data-update-section="{{ $update->id }}">
                                <!-- Update Header -->
                                <div class="update-header">
                                    <div>
                                        @if($update->status === 'pending')
                                            <input type="checkbox" class="form-check-input update-section-checkbox" 
                                                   data-update-section="{{ $update->id }}"
                                                   style="width: 16px; height: 16px; cursor: pointer; margin-right: 0.5rem;">
                                        @endif
                                        <strong style="font-size: 0.8125rem;"><i class="fas fa-file-alt me-1"></i>Request #{{ $update->id }}</strong>
                                        <span class="text-muted ms-2" style="font-size: 0.75rem;">{{ $update->created_at->format('d M Y, h:i A') }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        {!! $update->status_badge !!}
                                    </div>
                                </div>
                                
                                <!-- Fields -->
                                @php
                                    $trulyPendingFields = [];
                                    foreach($update->pending_changes as $field => $change) {
                                        $isApproved = isset($update->approved_fields[$field]);
                                        $isRejected = isset($update->rejected_fields[$field]);
                                        if (!$isApproved && !$isRejected) {
                                            $trulyPendingFields[$field] = $change;
                                        }
                                    }
                                @endphp
                                
                                @if(count($trulyPendingFields) > 0)
                                @foreach($trulyPendingFields as $field => $change)
                                    <div class="field-row" data-field-row="{{ $update->id }}-{{ $field }}">
                                        <div class="field-top">
                                            <div class="field-content">
                                                <div class="field-name">
                                                    <span>{{ ucfirst(str_replace('_', ' ', $field)) }}</span>
                                                    <span class="badge bg-warning text-dark" style="font-size: 0.6875rem;">Pending Review</span>
                                                </div>
                                                <div class="value-grid">
                                                    <div class="value-box old-value">
                                                        @if(is_array($change['old']))
                                                            {{ json_encode($change['old']) }}
                                                        @elseif($field === 'academy_id')
                                                            @php
                                                                $oldAcademy = $change['old'] ? \App\Models\Academy::find($change['old']) : null;
                                                            @endphp
                                                            {{ $oldAcademy ? $oldAcademy->name . ' (ID: ' . $change['old'] . ')' : ($change['old'] ?: 'Empty') }}
                                                        @elseif($field === 'coach_id')
                                                            @php
                                                                $oldCoach = $change['old'] ? \App\Models\Athlete::find($change['old']) : null;
                                                            @endphp
                                                            {{ $oldCoach ? $oldCoach->name . ' (ID: ' . $change['old'] . ')' : ($change['old'] ?: 'Empty') }}
                                                        @else
                                                            {{ $change['old'] ?: 'Empty' }}
                                                        @endif
                                                    </div>
                                                    <div class="arrow-separator">
                                                        <i class="fas fa-arrow-right"></i>
                                                    </div>
                                                    <div class="value-box new-value">
                                                        @if(is_array($change['new']))
                                                            {{ json_encode($change['new']) }}
                                                        @elseif($field === 'academy_id')
                                                            @php
                                                                $newAcademy = $change['new'] ? \App\Models\Academy::find($change['new']) : null;
                                                            @endphp
                                                            {{ $newAcademy ? $newAcademy->name . ' (ID: ' . $change['new'] . ')' : ($change['new'] ?: 'Empty') }}
                                                        @elseif($field === 'coach_id')
                                                            @php
                                                                $newCoach = $change['new'] ? \App\Models\Athlete::find($change['new']) : null;
                                                            @endphp
                                                            {{ $newCoach ? $newCoach->name . ' (ID: ' . $change['new'] . ')' : ($change['new'] ?: 'Empty') }}
                                                        @else
                                                            {{ $change['new'] }}
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="action-buttons">
                                                <button type="button" class="btn-action btn-approve" 
                                                        onclick="approveField({{ $update->id }}, '{{ $field }}')" 
                                                        title="Approve this change"
                                                        data-field-btn="{{ $update->id }}-{{ $field }}">
                                                    <i class="fas fa-check"></i>
                                                    <span>Approve</span>
                                                </button>
                                                <button type="button" class="btn-action btn-reject" 
                                                        onclick="rejectField({{ $update->id }}, '{{ $field }}')" 
                                                        title="Reject this change"
                                                        data-field-btn="{{ $update->id }}-{{ $field }}">
                                                    <i class="fas fa-times"></i>
                                                    <span>Reject</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                @else
                                <div class="field-row">
                                    <div class="alert alert-info mb-0" style="font-size: 0.8125rem;">
                                        <i class="fas fa-info-circle me-1"></i>
                                        All fields in this request have been processed. No pending changes to review.
                                    </div>
                                </div>
                                @endif
                                
                                @if(count($update->approved_fields ?? []) > 0 || count($update->rejected_fields ?? []) > 0)
                                <div class="field-row" style="background: #f8f9fa; border-top: 2px solid #dee2e6;">
                                    <div class="field-content">
                                        <div class="field-name">
                                            <span><i class="fas fa-history me-1"></i>Previously Processed Fields</span>
                                        </div>
                                        <div class="row g-2">
                                            @if(count($update->approved_fields ?? []) > 0)
                                            <div class="col-md-6">
                                                <div class="alert alert-success mb-0" style="font-size: 0.75rem; padding: 0.5rem;">
                                                    <strong><i class="fas fa-check me-1"></i>Approved ({{ count($update->approved_fields) }}):</strong>
                                                    <div class="mt-1">
                                                        @foreach($update->approved_fields as $field => $value)
                                                            <span class="badge bg-success me-1" style="font-size: 0.625rem;">{{ ucfirst(str_replace('_', ' ', $field)) }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            @if(count($update->rejected_fields ?? []) > 0)
                                            <div class="col-md-6">
                                                <div class="alert alert-danger mb-0" style="font-size: 0.75rem; padding: 0.5rem;">
                                                    <strong><i class="fas fa-times me-1"></i>Rejected ({{ count($update->rejected_fields) }}):</strong>
                                                    <div class="mt-1">
                                                        @foreach($update->rejected_fields as $field => $data)
                                                            <span class="badge bg-danger me-1" style="font-size: 0.625rem;">{{ ucfirst(str_replace('_', ' ', $field)) }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Update Actions -->
                                @php
                                    $trulyPendingCount = 0;
                                    foreach($update->pending_changes as $field => $change) {
                                        if (!isset($update->approved_fields[$field]) && !isset($update->rejected_fields[$field])) {
                                            $trulyPendingCount++;
                                        }
                                    }
                                @endphp
                                @if($trulyPendingCount > 0)
                                <div class="update-actions">
                                    <div style="font-size: 0.75rem; color: #6b7280;">
                                        <i class="fas fa-info-circle me-1"></i>{{ $trulyPendingCount }} field(s) pending review
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-success btn-sm" 
                                                onclick="approveAllPendingFields({{ $update->id }})">
                                            <i class="fas fa-check-double me-1"></i>Approve All ({{ $trulyPendingCount }})
                                        </button>
                                        <button type="button" class="btn btn-warning btn-sm" 
                                                onclick="rejectAllPendingFields({{ $update->id }})">
                                            <i class="fas fa-times-circle me-1"></i>Reject All ({{ $trulyPendingCount }})
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                onclick="deleteUpdate({{ $update->id }})">
                                            <i class="fas fa-trash me-1"></i>Delete Request
                                        </button>
                                    </div>
                                </div>
                                @elseif(count($update->pending_changes) > 0)
                                <div class="update-actions">
                                    <div style="font-size: 0.75rem; color: #6b7280;">
                                        <i class="fas fa-check-circle me-1"></i>All fields in this request have been processed
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                onclick="deleteUpdate({{ $update->id }})">
                                            <i class="fas fa-trash me-1"></i>Delete Request
                                        </button>
                                    </div>
                                </div>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach

        <x-pagination-controls :paginator="$updates" />
    @else
        <div class="card" style="border-radius: 12px;">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h5 class="text-muted mt-3">No Profile Update Requests</h5>
                    <p class="text-muted">No profile update requests found matching your criteria.</p>
                </div>
            </div>
        </div>
    @endif
</div>

    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-close other accordions when one opens
document.addEventListener('show.bs.collapse', function (e) {
    const openAccordions = document.querySelectorAll('.accordion-collapse.show');
    openAccordions.forEach(accordion => {
        if (accordion !== e.target) {
            const bsCollapse = bootstrap.Collapse.getInstance(accordion);
            if (bsCollapse) {
                bsCollapse.hide();
            }
        }
    });
});

// Update section checkbox - enable/disable approved sections
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('update-section-checkbox')) {
        const sectionId = e.target.dataset.updateSection;
        const section = document.querySelector(`[data-update-section="${sectionId}"]`);
        
        if (section && section.classList.contains('approved-section')) {
            if (e.target.checked) {
                section.classList.add('active');
            } else {
                section.classList.remove('active');
            }
        }
    }
    
    // Handle athlete checkbox changes
    if (e.target.classList.contains('athlete-checkbox')) {
        updateBulkActions();
    }
});

// Update bulk actions visibility and counts
function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.athlete-checkbox:checked');
    const count = checkedBoxes.length;
    
    document.getElementById('selectedCount').textContent = count;
    document.getElementById('selectedCountDelete').textContent = count;
    document.getElementById('selectedCountHeader').textContent = count;
    
    const bulkCard = document.getElementById('bulkActionsCard');
    const bulkHeaderBtn = document.getElementById('bulkDeleteHeaderBtn');
    
    if (count > 0) {
        bulkCard.style.display = 'block';
        bulkHeaderBtn.style.display = 'inline-block';
    } else {
        bulkCard.style.display = 'none';
        bulkHeaderBtn.style.display = 'none';
    }
}

function approveField(updateId, field) {
    if (confirm(`Are you sure you want to approve the ${field.replace('_', ' ')} field?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/profile-updates/${updateId}/approve-fields`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        const fieldInput = document.createElement('input');
        fieldInput.type = 'hidden';
        fieldInput.name = 'fields[]';
        fieldInput.value = field;
        form.appendChild(fieldInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function rejectField(updateId, field) {
    const reason = prompt(`Please provide a reason for rejecting the ${field.replace('_', ' ')} field:`);
    if (reason && reason.trim()) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/profile-updates/${updateId}/reject-fields`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        const fieldInput = document.createElement('input');
        fieldInput.type = 'hidden';
        fieldInput.name = 'fields[]';
        fieldInput.value = field;
        form.appendChild(fieldInput);
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'rejection_reason';
        reasonInput.value = reason.trim();
        form.appendChild(reasonInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Approve all pending fields in a request
function approveAllPendingFields(updateId) {
    if (confirm('Are you sure you want to approve all pending fields in this request?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/profile-updates/${updateId}/update-status`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'approve_pending';
        form.appendChild(actionInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Reject all pending fields in a request
function rejectAllPendingFields(updateId) {
    const reason = prompt('Please provide a reason for rejecting all pending fields in this request:');
    if (reason && reason.trim()) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/profile-updates/${updateId}/update-status`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'reject_pending';
        form.appendChild(actionInput);
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'rejection_reason';
        reasonInput.value = reason.trim();
        form.appendChild(reasonInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Bulk approve selected athletes' pending updates
function bulkApprove() {
    const checkedBoxes = document.querySelectorAll('.athlete-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one athlete.');
        return;
    }
    
    if (confirm(`Are you sure you want to approve all pending updates for ${checkedBoxes.length} selected athletes?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/profile-updates/bulk-approve';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        // Get all pending update IDs for selected athletes
        checkedBoxes.forEach(checkbox => {
            const athleteId = checkbox.dataset.athleteId;
            const athleteSection = checkbox.closest('.accordion-item');
            const pendingUpdates = athleteSection.querySelectorAll('[data-update-section]');
            
            pendingUpdates.forEach(updateSection => {
                if (!updateSection.classList.contains('approved-section')) {
                    const updateId = updateSection.dataset.updateSection;
                    const updateInput = document.createElement('input');
                    updateInput.type = 'hidden';
                    updateInput.name = 'update_ids[]';
                    updateInput.value = updateId;
                    form.appendChild(updateInput);
                }
            });
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Bulk delete
function bulkDelete() {
    const checkedBoxes = document.querySelectorAll('.athlete-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one athlete.');
        return;
    }
    
    if (confirm(`Are you sure you want to delete all profile updates for ${checkedBoxes.length} selected athletes? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/profile-updates/bulk-delete';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfToken);
        
        // Get all update IDs for selected athletes
        checkedBoxes.forEach(checkbox => {
            const athleteId = checkbox.dataset.athleteId;
            const athleteSection = checkbox.closest('.accordion-item');
            const allUpdates = athleteSection.querySelectorAll('[data-update-section]');
            
            allUpdates.forEach(updateSection => {
                const updateId = updateSection.dataset.updateSection;
                const updateInput = document.createElement('input');
                updateInput.type = 'hidden';
                updateInput.name = 'update_ids[]';
                updateInput.value = updateId;
                form.appendChild(updateInput);
            });
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Delete single update
function deleteUpdate(updateId) {
    if (confirm('Are you sure you want to delete this profile update? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/profile-updates/${updateId}`;
        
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