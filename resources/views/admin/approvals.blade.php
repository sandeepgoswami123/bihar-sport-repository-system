@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Athlete Approvals</h1>
        <div class="d-flex gap-2">
            @if(\App\Services\AuthService::isSuperAdmin())
                <div class="input-group" style="max-width: 200px;">
                    <select class="form-select" id="bulkRoleSelect">
                        <option value="athlete">As Athlete</option>
                        <option value="coach">As Coach</option>
                        <option value="scientist">As Scientist</option>
                    </select>
                </div>
            @endif
            <button type="button" class="btn btn-success" onclick="bulkApprove()">
                <i class="fas fa-check me-2"></i>Approve Selected
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Pending Approvals ({{ $pendingAthletes->total() }})
            </h6>
        </div>
        <div class="card-body">
            @if($pendingAthletes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>Athlete Details</th>
                                <th>KYC Information</th>
                                <th>Registration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingAthletes as $athlete)
                                <tr>
                                    <td><input type="checkbox" class="athlete-checkbox" value="{{ $athlete->id }}"></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $athlete->name }}</div>
                                                <div class="text-muted small">{{ $athlete->email }}</div>
                                                @if($athlete->google_id)
                                                    <span class="badge bg-info">Google Verified</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="badge bg-success mb-1">
                                                <i class="fas fa-check-circle me-1"></i>KYC Verified
                                            </span>
                                            @if($athlete->profile)
                                                <div class="small text-muted">
                                                    <i class="fas fa-user me-1"></i>Profile data available
                                                </div>
                                                @if(isset($athlete->profile['name']))
                                                    <div class="small">Name: {{ $athlete->profile['name'] }}</div>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $athlete->created_at->format('M d, Y') }}</div>
                                        <div class="small text-muted">{{ $athlete->created_at ? $athlete->created_at->diffForHumans() : 'Unknown' }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-2">
                                            @if(\App\Services\AuthService::isSuperAdmin())
                                                <div class="input-group input-group-sm">
                                                    <select class="form-select role-select" data-athlete-id="{{ $athlete->id }}" style="max-width: 120px;">
                                                        <option value="athlete" {{ $athlete->user_role === 'athlete' ? 'selected' : '' }}>Athlete</option>
                                                        <option value="coach" {{ $athlete->user_role === 'coach' ? 'selected' : '' }}>Coach</option>
                                                        <option value="scientist" {{ $athlete->user_role === 'scientist' ? 'selected' : '' }}>Scientist</option>
                                                    </select>
                                                </div>
                                            @endif
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-success approve-btn" 
                                                        data-athlete-id="{{ $athlete->id }}" 
                                                        data-athlete-name="{{ $athlete->name }}">
                                                    <i class="fas fa-check me-1"></i>Approve
                                                </button>
                                                <form method="POST" action="{{ route('admin.applications.reject', $athlete) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger" 
                                                            onclick="return confirm('Reject {{ $athlete->name }}? This will reset their KYC status.')">
                                                        <i class="fas fa-times me-1"></i>Reject
                                                    </button>
                                                </form>
                                                <a href="{{ route('admin.athlete-management.athletes.edit', $athlete) }}" class="btn btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($pendingAthletes->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $pendingAthletes->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Pending Approvals</h5>
                    <p class="text-muted">All verified athletes have been processed.</p>
                    <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-primary">
                        <i class="fas fa-users me-2"></i>View All Athletes
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.getElementById('selectAll')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.athlete-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

// Handle individual approve buttons
document.querySelectorAll('.approve-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const athleteId = this.dataset.athleteId;
        const athleteName = this.dataset.athleteName;
        const roleSelect = document.querySelector(`.role-select[data-athlete-id="${athleteId}"]`);
        const userRole = roleSelect ? roleSelect.value : 'athlete';
        
        if (!confirm(`Approve ${athleteName} as ${userRole}?`)) {
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/applications/approve/${athleteId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        @if(\App\Services\AuthService::isSuperAdmin())
        const roleInput = document.createElement('input');
        roleInput.type = 'hidden';
        roleInput.name = 'user_role';
        roleInput.value = userRole;
        form.appendChild(roleInput);
        @endif
        
        document.body.appendChild(form);
        form.submit();
    });
});

function bulkApprove() {
    const selected = Array.from(document.querySelectorAll('.athlete-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        alert('Please select athletes to approve');
        return;
    }
    
    @if(\App\Services\AuthService::isSuperAdmin())
    const bulkRole = document.getElementById('bulkRoleSelect').value;
    if (!confirm(`Approve ${selected.length} selected athletes as ${bulkRole}s?`)) {
        return;
    }
    @else
    if (!confirm(`Approve ${selected.length} selected athletes?`)) {
        return;
    }
    @endif
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.applications.bulk-approve") }}';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    @if(\App\Services\AuthService::isSuperAdmin())
    const roleInput = document.createElement('input');
    roleInput.type = 'hidden';
    roleInput.name = 'user_role';
    roleInput.value = bulkRole;
    form.appendChild(roleInput);
    @endif
    
    selected.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'athlete_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection