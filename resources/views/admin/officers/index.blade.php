@extends('layouts.admin')
@section('title', 'Officers Management')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Officers Management</h1>
            <p class="mb-0" style="color: var(--text-muted);">Manage all officers</p>
        </div>
        <a href="{{ route('admin.officers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Officer
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover responsive-md align-middle">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Federation Admin</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Designation</th>
                            <th>Sports</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($officers as $officer)
                        <tr>
                            <td>
                                @if($officer->photo)
                                    <img src="{{ asset('storage/' . $officer->photo) }}" alt="{{ $officer->name }}" 
                                         style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                                @else
                                    <div style="width: 40px; height: 40px; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                        {{ strtoupper(substr($officer->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $officer->name }}</td>
                            <td>
                                @if($officer->federationAdmin)
                                    <span class="badge bg-info">{{ $officer->federationAdmin->name }}</span>
                                @else
                                    <span class="text-muted">Not Assigned</span>
                                @endif
                            </td>
                            <td>{{ $officer->email }}</td>
                            <td>{{ $officer->phone }}</td>
                            <td>{{ $officer->designation }}</td>
                            <td>{{ $officer->sports }}</td>
                            <td>{!! $officer->status_badge !!}</td>
                            <td>
                                <a href="{{ route('admin.officers.show', $officer->id) }}" class="btn btn-sm btn-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.officers.edit', $officer->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteOfficer({{ $officer->id }})" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">No officers found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $officers->links() }}
            </div>
        </div>
    </div>
</div>

<script>
function deleteOfficer(id) {
    if (confirm('Are you sure you want to delete this officer?')) {
        fetch(`/admin/officers/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            alert('Officer deleted successfully');
            location.reload();
        })
        .catch(error => {
            alert('Error deleting officer');
        });
    }
}
</script>
@endsection
