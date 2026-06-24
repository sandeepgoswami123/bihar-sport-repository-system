@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Verified KYC Records</h1>
        <a href="{{ route('admin.kyc.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search Filter -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-lg-8 col-md-8 col-12">
                    <input type="text" class="form-control" name="search" placeholder="Search by name, email, or Aadhaar number..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-lg-4 col-md-4 col-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-search me-1"></i>Search
                        </button>
                        <a href="{{ route('admin.kyc.verified') }}" class="btn btn-outline-secondary flex-fill">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Verified KYC Records ({{ $athletes->total() }})</h6>
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-sm btn-warning" onclick="bulkAction('reset')">
                        <i class="fas fa-redo me-1"></i>Reset Selected
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;"><input type="checkbox" id="selectAll"></th>
                            <th>Athlete</th>
                            <th>Phone</th>
                            <th>DOB</th>
                            <th>Gender</th>
                            <th>State</th>
                            <th>Documents</th>
                            <th>Sports</th>
                            <th>Unique ID</th>
                            <th>Aadhaar Number</th>
                            <th>Verified Date</th>
                            <th>Approval Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($athletes as $athlete)
                            <tr>
                                <td><input type="checkbox" class="user-checkbox" value="{{ $athlete->id }}"></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 35px; height: 35px;">
                                                {{ strtoupper(substr($athlete->name, 0, 1)) }}
                                            </div>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $athlete->name }}</div>
                                            <div class="text-muted small">{{ $athlete->email }}</div>
                                            @if($athlete->father_name)
                                                <div class="text-muted small">S/O: {{ $athlete->father_name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $athlete->formatted_phone ?? 'N/A' }}</td>
                                <td>{{ $athlete->dob ? $athlete->dob->format('M d, Y') : 'N/A' }}</td>
                                <td>{{ $athlete->gender_display }}</td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-info">
                                            <i class="fas fa-id-card me-1"></i>{{ $athlete->getStateName() ?? 'N/A' }}
                                        </span>
                                        @if($athlete->getSelectedStateName())
                                            <span class="badge bg-success">
                                                <i class="fas fa-plus-circle me-1"></i>{{ $athlete->getSelectedStateName() }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($athlete->documents)
                                        @php
                                            $docs = $athlete->documents;
                                            $docCount = is_array($docs) ? count($docs) : 0;
                                        @endphp
                                        @if($docCount > 0)
                                            <span class="badge bg-success">
                                                <i class="fas fa-file me-1"></i>{{ $docCount }} file{{ $docCount > 1 ? 's' : '' }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No docs</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">No docs</span>
                                    @endif
                                </td>
                                <td>
                                    @if($athlete->sports)
                                        @php
                                            $sports = is_array($athlete->sports) ? $athlete->sports : json_decode($athlete->sports, true);
                                            $sportsCount = is_array($sports) ? count($sports) : 0;
                                        @endphp
                                        @if($sportsCount > 0)
                                            <span class="badge bg-primary">
                                                <i class="fas fa-trophy me-1"></i>{{ $sportsCount }} sport{{ $sportsCount > 1 ? 's' : '' }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No sports</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">No sports</span>
                                    @endif
                                </td>
                                <td>{{ $athlete->unique_id ?? 'Not assigned' }}</td>
                                <td>
                                    @if($athlete->aadhaar_number)
                                        <span class="font-monospace">{{ substr($athlete->aadhaar_number, 0, 4) }}****{{ substr($athlete->aadhaar_number, -4) }}</span>
                                    @else
                                        <span class="text-muted">Not available</span>
                                    @endif
                                </td>
                                <td>{{ $athlete->updated_at->format('M d, Y H:i') }}</td>
                                <td>
                                    @if($athlete->is_approved)
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-warning">Pending Approval</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.kyc.show', $athlete) }}" class="btn btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.kyc.reset', $athlete) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning" title="Reset KYC" onclick="return confirm('Reset KYC for this athlete?')">
                                                <i class="fas fa-redo"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-4">
                                    <i class="fas fa-check-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No verified KYC records found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($athletes->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $athletes->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(checkbox => checkbox.checked = this.checked);
});

function bulkAction(action) {
    const selected = Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value);
    
    if (selected.length === 0) {
        alert('Please select athletes first');
        return;
    }
    
    if (!confirm(`${action.charAt(0).toUpperCase() + action.slice(1)} KYC for ${selected.length} selected athletes?`)) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.kyc.bulk-action") }}';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    form.appendChild(actionInput);
    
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