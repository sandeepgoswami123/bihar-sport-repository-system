@extends('layouts.admin')
@section('title', 'Create Federation Admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Create Federation Admin</h1>
            <p class="mb-0 text-muted">Add a new federation administrator</p>
        </div>
        <div>
            <a href="{{ route('admin.federation-admins.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Federation Admin Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.federation-admins.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="federation_id" class="form-label">Select Federation <span class="text-danger">*</span></label>
                                    <select class="form-select @error('federation_id') is-invalid @enderror" id="federation_id" name="federation_id" required>
                                        <option value="">Select Federation</option>
                                        @foreach($federations as $federation)
                                            <option value="{{ $federation->id }}" {{ old('federation_id') == $federation->id ? 'selected' : '' }}
                                                @if(isset($existingFederationAdmins[$federation->id])) disabled @endif>
                                                {{ $federation->name }}
                                                @if(isset($existingFederationAdmins[$federation->id]))
                                                    (Already assigned to: {{ $existingFederationAdmins[$federation->id]->name }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('federation_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Association Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required
                                           placeholder="Select state to auto-generate or type custom name">
                                    <small class="text-muted">Auto-generated from state selection. You can edit to add extra words (e.g., "Maharashtra Martial Arts")</small>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required placeholder="Create a secure password" minlength="8">
                                    <small class="text-muted">Must be at least 8 characters with letters, numbers, and special characters</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required placeholder="Re-enter the password" minlength="8">
                                    <small class="text-muted">Must exactly match the password above</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    @include('components.phone-input', [
                                        'name' => 'phone',
                                        'id' => 'phone',
                                        'value' => old('phone'),
                                        'errors' => $errors
                                    ])
                                </div>
                                
                                <div class="mb-3">
                                    <label for="state_logo" class="form-label">State Logo</label>
                                    <input type="file" class="form-control @error('state_logo') is-invalid @enderror" 
                                           id="state_logo" name="state_logo" accept="image/*" onchange="previewLogo(this)">
                                    <small class="text-muted">Upload state association logo (JPG, PNG, GIF - Max: 2MB)</small>
                                    <div id="logo-preview" class="mt-2" style="display: none;">
                                        <img id="logo-img" src="" alt="Logo Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                                    </div>
                                    @error('state_logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Documents</label>
                                    <div id="documents-container">
                                        <div class="document-input mb-2">
                                            <div class="row g-2">
                                                <div class="col-4">
                                                    <select class="form-select form-select-sm" name="document_types[]">
                                                        <option value="">Document Type</option>
                                                        <option value="pan">PAN Card</option>
                                                        <option value="aadhaar">Aadhaar Card</option>
                                                        <option value="certificate">Certificate</option>
                                                        <option value="license">License</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <input type="file" class="form-control form-control-sm @error('documents.*') is-invalid @enderror" 
                                                           name="documents[]" accept=".pdf,.jpg,.jpeg,.png">
                                                </div>
                                                <div class="col-2">
                                                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeDocumentField(this)" style="display: none;">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addDocumentField()">
                                        <i class="fas fa-plus me-1"></i>Add More Documents
                                    </button>
                                    <small class="text-muted d-block mt-1">Upload relevant documents (PDF, JPEG, PNG - Max: 5MB each)</small>
                                    @error('documents.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                
                            </div>
                        </div>
                        

                        
                        <hr>
                        
                        <div class="mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="mb-3"><i class="fas fa-user-tag me-2"></i>Quick Role Assignment</h6>
                                    <div class="mb-3">
                                        <label for="role_id" class="form-label">Select Predefined Role</label>
                                        <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id">
                                            <option value="">Select Role (Optional)</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                                    {{ $role->display_name }} ({{ $role->permissions->count() }} permissions)
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Or select individual permissions below</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-3"><i class="fas fa-key me-2"></i>Individual Permissions</h6>
                                    <div style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; padding: 15px; border-radius: 5px;">
                                        @foreach($permissions as $module => $modulePermissions)
                                            <div class="mb-3">
                                                <h6 class="text-primary mb-2"><i class="fas fa-folder me-1"></i>{{ ucfirst($module) }}</h6>
                                                @foreach($modulePermissions as $permission)
                                                    <div class="form-check mb-1">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="permissions[]" value="{{ $permission->id }}" 
                                                               id="permission_{{ $permission->id }}"
                                                               {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label small" for="permission_{{ $permission->id }}">
                                                            {{ $permission->display_name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">Individual permissions will override role selection</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.federation-admins.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Federation Admin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
         <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Federation Admin Privileges</h5>
                </div>
                <div class="card-body">
                    <div class="small">
                        <p class="text-muted">Federation administrators will have the following permissions:</p>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-users me-2"></i>Manage Athletes (State Only)</span>
                            <i class="fas fa-check text-success"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-file-alt me-2"></i>Review Applications</span>
                            <i class="fas fa-check text-success"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-id-card me-2"></i>KYC Verification</span>
                            <i class="fas fa-check text-success"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-chart-bar me-2"></i>State Reports</span>
                            <i class="fas fa-check text-success"></i>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-user-shield me-2"></i>Create Federation Admins</span>
                            <i class="fas fa-times text-danger"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><i class="fas fa-cog me-2"></i>System Settings</span>
                            <i class="fas fa-times text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Role and permission data for JavaScript
const rolePermissions = {
    @foreach($roles as $role)
        {{ $role->id }}: [{{ $role->permissions->pluck('id')->join(',') }}],
    @endforeach
};
document.addEventListener('DOMContentLoaded', function() {
    // Handle role selection to auto-check permissions
    const roleSelect = document.getElementById('role_id');
    const permissionCheckboxes = document.querySelectorAll('input[name="permissions[]"]');
    
    roleSelect.addEventListener('change', function() {
        const selectedRoleId = this.value;
        
        // Uncheck all permissions first
        permissionCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
            checkbox.disabled = false;
        });
        
        // If role is selected, check its permissions and disable checkboxes
        if (selectedRoleId && rolePermissions[selectedRoleId]) {
            rolePermissions[selectedRoleId].forEach(permissionId => {
                const checkbox = document.getElementById('permission_' + permissionId);
                if (checkbox) {
                    checkbox.checked = true;
                    checkbox.disabled = true; // Disable when role is selected
                }
            });
        }
    });
    
    // Clear role selection when individual permissions are manually changed
    permissionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            // If checkbox is manually changed and not disabled, clear role selection
            if (!this.disabled) {
                roleSelect.value = '';
                
                // Enable all checkboxes for individual selection
                permissionCheckboxes.forEach(cb => {
                    cb.disabled = false;
                });
            }
        });
    });
    const federationSelect = document.getElementById('federation_id');
    const nameInput = document.getElementById('name');
    
    function toTitleCase(str) {
        return str.toLowerCase().split(' ').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1)
        ).join(' ');
    }
    
    // Auto-generate name when federation changes
    federationSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.value) {
            const federationName = selectedOption.text;
            nameInput.value = federationName;
        }
    });
    
    // Apply title case formatting when user types
    nameInput.addEventListener('blur', function() {
        if (this.value.trim()) {
            this.value = toTitleCase(this.value.trim());
        }
    });
    
    // Generate name on page load if federation is selected but name is empty
    if (federationSelect.value && !nameInput.value) {
        const selectedOption = federationSelect.options[federationSelect.selectedIndex];
        if (selectedOption) {
            nameInput.value = selectedOption.text;
        }
    }
});

function previewLogo(input) {
    const preview = document.getElementById('logo-preview');
    const img = document.getElementById('logo-img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

function addDocumentField() {
    const container = document.getElementById('documents-container');
    const newField = document.createElement('div');
    newField.className = 'document-input mb-2';
    newField.innerHTML = `
        <div class="row g-2">
            <div class="col-4">
                <select class="form-select form-select-sm" name="document_types[]">
                    <option value="">Document Type</option>
                    <option value="pan">PAN Card</option>
                    <option value="aadhaar">Aadhaar Card</option>
                    <option value="certificate">Certificate</option>
                    <option value="license">License</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="col-6">
                <input type="file" class="form-control form-control-sm" name="documents[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <div class="col-2">
                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeDocumentField(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newField);
    updateRemoveButtons();
}

function removeDocumentField(button) {
    button.closest('.document-input').remove();
    updateRemoveButtons();
}

function updateRemoveButtons() {
    const fields = document.querySelectorAll('.document-input');
    fields.forEach((field, index) => {
        const removeBtn = field.querySelector('.btn-outline-danger');
        if (fields.length > 1) {
            removeBtn.style.display = 'block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}
</script>
@endsection