@extends('layouts.admin')
@section('title', 'View Academies')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">View Academies</h1>
            <p class="mb-0" style="color: var(--text-muted);">Manage academies in the Eklavya Portal</p>
        </div>
        <a href="{{ route('admin.eklavya.academy.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Academy
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(request('search'))
        <div class="alert alert-info alert-dismissible fade show">
            <i class="fas fa-search me-2"></i>Search results for: <strong>"{{ request('search') }}"</strong>
            <span class="badge bg-primary ms-2">{{ $academies->total() }} {{ Str::plural('result', $academies->total()) }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0" style="color: var(--text-color);">All Academies</h5>
                </div>
                <div class="col-md-6">
                    <form method="GET" action="{{ route('admin.eklavya.academy.view') }}" class="search-form">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search by Academy ID, Name, or Email..." 
                                   value="{{ request('search') }}">
                            <div class="input-group-append">
                                @if(request('search'))
                                    <a href="{{ route('admin.eklavya.academy.view') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($academies->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Logo</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Academy ID</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Athletes</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Coaches</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Scientists</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Name</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Email</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Phone</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">State</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">District</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Sports</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Status</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Created</th>
                                <th style="color: var(--text-color); border-color: var(--border-color);">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($academies as $academy)
                                <tr style="border-color: var(--border-color);">
                                    <td style="border-color: var(--border-color);">
                                        @if($academy->logo)
                                            <img src="{{ asset('storage/' . $academy->logo) }}" 
                                                 alt="Logo" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-graduation-cap text-white"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        <span class="badge bg-primary academy-id" style="cursor: pointer;" onclick="showAcademyDetails('{{ $academy->unique_id }}')">
                                            {{ $academy->unique_id }}
                                        </span>
                                    </td>
                                    <td style="border-color: var(--border-color); text-align: center;">
                                        <span class="badge bg-primary">{{ $academy->athletes_count ?? 0 }}</span>
                                    </td>
                                    <td style="border-color: var(--border-color); text-align: center;">
                                        <span class="badge bg-success">{{ $academy->coaches_count ?? 0 }}</span>
                                    </td>
                                    <td style="border-color: var(--border-color); text-align: center;">
                                        <span class="badge bg-info">{{ $academy->scientists_count ?? 0 }}</span>
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        {{ $academy->name }}
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        {{ $academy->email }}
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        {{ $academy->phone }}
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        {{ $academy->state->name ?? 'N/A' }}
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        {{ $academy->district }}
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($academy->sports_list_names as $sport)
                                                <span class="badge bg-info text-dark small">{{ $sport }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td style="border-color: var(--border-color);">
                                        {!! $academy->status_badge !!}
                                    </td>
                                    <td style="border-color: var(--border-color); color: var(--text-color);">
                                        {{ $academy->created_at->format('M d, Y') }}
                                    </td>
                                    <td style="border-color: var(--border-color);">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.eklavya.academy.edit', $academy->id) }}" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.eklavya.academy.destroy', $academy->id) }}" 
                                                  class="d-inline" onsubmit="return confirm('Are you sure you want to delete this academy?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($academies->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $academies->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                    <h5 style="color: var(--text-color);">No Academies Found</h5>
                    <p style="color: var(--text-muted);">Start by creating your first academy.</p>
                    <a href="{{ route('admin.eklavya.academy.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Academy
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Academy Details Modal -->
<div class="modal fade" id="academyDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Academy Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="academyDetailsContent">
                <div class="text-center py-4">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Academy details modal function
function showAcademyDetails(academyId) {
    const modal = new bootstrap.Modal(document.getElementById('academyDetailsModal'));
    const content = document.getElementById('academyDetailsContent');
    
    const rows = document.querySelectorAll('tbody tr');
    let academyRow = null;
    
    rows.forEach(row => {
        const id = row.querySelector('.academy-id')?.textContent.trim();
        if (id === academyId) {
            academyRow = row;
        }
    });
    
    if (academyRow) {
        const cells = academyRow.querySelectorAll('td');
        const logo = cells[0].querySelector('img')?.src || '';
        const athletes = cells[2].querySelector('.badge')?.textContent || '0';
        const coaches = cells[3].querySelector('.badge')?.textContent || '0';
        const scientists = cells[4].querySelector('.badge')?.textContent || '0';
        const name = cells[5].textContent.trim();
        const email = cells[6].textContent.trim();
        const phone = cells[7].textContent.trim();
        const state = cells[8].textContent.trim();
        const district = cells[9].textContent.trim();
        const status = cells[11].innerHTML;
        const created = cells[12].textContent.trim();
        
        content.innerHTML = `
            <div class="row">
                <div class="col-md-3 text-center mb-3">
                    ${logo ? `<img src="${logo}" class="img-fluid rounded" style="max-height: 150px;">` : '<div class="bg-secondary rounded p-4"><i class="fas fa-graduation-cap fa-3x text-white"></i></div>'}
                </div>
                <div class="col-md-9">
                    <h4>${name}</h4>
                    <p class="mb-1"><strong>Academy ID:</strong> <span class="badge bg-primary">${academyId}</span></p>
                    <p class="mb-1"><strong>Email:</strong> ${email}</p>
                    <p class="mb-1"><strong>Phone:</strong> ${phone}</p>
                    <p class="mb-1"><strong>State:</strong> ${state}</p>
                    <p class="mb-1"><strong>District:</strong> ${district}</p>
                    <p class="mb-1"><strong>Status:</strong> ${status}</p>
                    <p class="mb-1"><strong>Created:</strong> ${created}</p>
                </div>
            </div>
            <hr>
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h3>${athletes}</h3>
                            <p class="mb-0">Athletes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h3>${coaches}</h3>
                            <p class="mb-0">Coaches</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h3>${scientists}</h3>
                            <p class="mb-0">Scientists</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        modal.show();
    }
}
</script>
@endpush
@endsection