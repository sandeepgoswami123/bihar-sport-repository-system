@extends('layouts.federation-admin')
@section('title', 'Add Category')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Add Category</h1>
            <p class="mb-0" style="color: var(--text-muted);">Create a new category</p>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Category Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('federation-admin.categories.store') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="age_category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('age_category_id') is-invalid @enderror" 
                                    id="age_category_id" name="age_category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $key => $value)
                                    <option value="{{ $key }}" {{ old('age_category_id') == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('age_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Age Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" placeholder="Enter category name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @if($existingCategories->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Existing Categories</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                
                                    <th>Category</th>
                                    <th>Age Category Name</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($existingCategories as $category)
                                <tr>
                                 
                                    <td><span class="badge bg-info">{{ $category->age_category_id }}</span></td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="showPreview({{ $category->id }})">
                                            <i class="fas fa-eye"></i> Preview
                                        </button>
                                        <a href="{{ route('federation-admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCategory({{ $category->id }})">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Category Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const categories = @json($existingCategories);

function showPreview(id) {
    const category = categories.find(c => c.id === id);
    if (!category) return;
    
    const content = `
        <div class="row">
            <div class="col-12">
               
                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <p class="form-control-plaintext"><span class="badge bg-info">${category.age_category_id}</span></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <p class="form-control-plaintext">${category.name}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Created Date</label>
                    <p class="form-control-plaintext">${new Date(category.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('previewContent').innerHTML = content;
    new bootstrap.Modal(document.getElementById('previewModal')).show();
}

function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete this category?')) return;
    
    fetch(`/federation-admin/categories/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Failed to delete category');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error deleting category');
    });
}
</script>
@endsection