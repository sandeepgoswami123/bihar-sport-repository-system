@extends('layouts.admin')
@section('title', 'Add Officer')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0" style="color: var(--text-color);">Add Officer</h1>
            <p class="mb-0" style="color: var(--text-muted);">Create a new officer</p>
        </div>
        <a href="{{ route('admin.officers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header">
                    <h5 class="mb-0" style="color: var(--text-color);">Officer Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.officers.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="federation_admin_id" class="form-label">Select Federation Admin <span class="text-danger">*</span></label>
                                <select class="form-select @error('federation_admin_id') is-invalid @enderror" 
                                        id="federation_admin_id" name="federation_admin_id" required>
                                    <option value="">Select Federation Admin</option>
                                    @foreach($federationAdmins as $admin)
                                        <option value="{{ $admin->id }}" 
                                                data-sports='@json($admin->sports_mapping)'
                                                {{ old('federation_admin_id') == $admin->id ? 'selected' : '' }}>
                                            {{ $admin->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('federation_admin_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sports" class="form-label">Sports <span class="text-danger">*</span></label>
                                <select class="form-select @error('sports') is-invalid @enderror" 
                                        id="sports" name="sports" required disabled>
                                    <option value="">First select Federation Admin</option>
                                </select>
                                @error('sports')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                        </div>

                        <div class="row">
                                                        <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('designation') is-invalid @enderror" 
                                       id="designation" name="designation" value="{{ old('designation') }}" required>
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                            
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="photo" class="form-label">Photo</label>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                       id="photo" name="photo" accept="image/*">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload photo (JPEG, PNG, JPG, GIF - Max: 2MB)</div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.officers.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Officer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const federationSelect = document.getElementById('federation_admin_id');
    const sportsSelect = document.getElementById('sports');
    
    federationSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const sportsMapping = selectedOption.getAttribute('data-sports');
        
        // Clear sports options
        sportsSelect.innerHTML = '<option value="">Select Sport</option>';
        
        if (sportsMapping && sportsMapping !== 'null') {
            try {
                const sports = JSON.parse(sportsMapping);
                sportsSelect.disabled = false;
                
                // Add sports options
                if (Array.isArray(sports)) {
                    sports.forEach(sport => {
                        const option = document.createElement('option');
                        option.value = sport;
                        option.textContent = sport;
                        sportsSelect.appendChild(option);
                    });
                }
            } catch (e) {
                console.error('Error parsing sports mapping:', e);
                sportsSelect.disabled = true;
                sportsSelect.innerHTML = '<option value="">Error loading sports</option>';
            }
        } else {
            sportsSelect.disabled = true;
            sportsSelect.innerHTML = '<option value="">No sports available</option>';
        }
    });
    
    // Trigger change event if federation is pre-selected
    if (federationSelect.value) {
        federationSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
