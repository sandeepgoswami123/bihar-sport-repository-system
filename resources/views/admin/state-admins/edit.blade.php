@extends('layouts.admin')
@section('title', 'Edit Federation Admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Federation Admin</h1>
            <p class="mb-0 text-muted">Update federation administrator information</p>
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
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Federation Admin Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.federation-admins.update', $stateAdmin->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="federation_id" class="form-label">Select Federation <span class="text-danger">*</span></label>
                                    <select class="form-select @error('federation_id') is-invalid @enderror" id="federation_id" name="federation_id" required>
                                        <option value="">Select Federation</option>
                                        @foreach($federations as $federation)
                                            <option value="{{ $federation->id }}" {{ old('federation_id', $stateAdmin->federation_id) == $federation->id ? 'selected' : '' }}
                                                @if(isset($existingFederationAdmins[$federation->id]) && $federation->id != $stateAdmin->federation_id) disabled @endif>
                                                {{ $federation->name }}
                                                @if(isset($existingFederationAdmins[$federation->id]) && $federation->id != $stateAdmin->federation_id)
                                                    (Already assigned to: {{ $existingFederationAdmins[$federation->id]->name }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Association Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $stateAdmin->name) }}" required
                                           placeholder="Select state to auto-generate or type custom name">
                                    <small class="text-muted">Auto-generated from state selection. You can edit to add extra words (e.g., "Maharashtra Martial Arts")</small>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $stateAdmin->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                  <div class="mb-3">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Enter new password (optional)" minlength="8">
                                    <small class="text-muted">Leave blank to keep current password. If changing, must be at least 8 characters with letters, numbers, and special characters</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" placeholder="Re-enter new password" minlength="8">
                                    <small class="text-muted">Required only if changing password. Must match the new password above</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    @include('components.phone-input', [
                                        'name' => 'phone',
                                        'value' => old('phone', $stateAdmin->formatted_phone),
                                        'placeholder' => 'Enter phone number',
                                        'errors' => $errors,
                                        'label' => false
                                    ])
                                </div>
                                
                                <div class="mb-3">
                                    <label for="state_logo" class="form-label">State Logo</label>
                                    @if($stateAdmin->state_logo)
                                        <div class="mb-2">
                                            <img id="current-logo" src="{{ route('files.serve', str_replace('uploads/', '', $stateAdmin->state_logo)) }}" 
                                                 alt="Current Logo" class="img-thumbnail" 
                                                 style="max-width: 150px; max-height: 150px;">
                                            <div class="mt-1">
                                                <small class="text-success">Current: {{ basename($stateAdmin->state_logo) }}</small>
                                            </div>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control @error('state_logo') is-invalid @enderror" 
                                           id="state_logo" name="state_logo" accept="image/*" onchange="previewLogo(this)">
                                    <div id="logo-preview" class="mt-2" style="display: none;">
                                        <img id="logo-img" src="" alt="New Logo Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                                        <div class="mt-1">
                                            <small class="text-info">New logo preview</small>
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $stateAdmin->state_logo ? 'Upload new logo to replace current one' : 'Upload state association logo' }} (JPG, PNG, GIF - Max: 2MB)</small>
                                    @error('state_logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Documents</label>
                                    @if($stateAdmin->stateAdminDocuments && $stateAdmin->stateAdminDocuments->count() > 0)
                                        <div class="mb-3" id="existing-documents">
                                            <h6 class="text-success">Existing Documents ({{ $stateAdmin->stateAdminDocuments->count() }})</h6>
                                            @foreach($stateAdmin->stateAdminDocuments as $document)
                                                <div class="document-item border rounded p-2 mb-2" data-document-id="{{ $document->id }}">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="flex-grow-1">
                                                            <strong class="document-type">{{ $document->document_type_name }}</strong><br>
                                                            <small class="text-muted document-filename">{{ $document->file_name }}</small>
                                                        </div>
                                                        <div class="btn-group" role="group">
                                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewDocument('{{ route('files.serve', str_replace('uploads/', '', $document->file_path)) }}', '{{ $document->file_name }}')">
                                                                <i class="fas fa-eye"></i> View
                                                            </button>
                                                            <a href="{{ route('admin.federation-admins.documents.download', $document->id) }}" class="btn btn-sm btn-outline-success">
                                                                <i class="fas fa-download"></i> Download
                                                            </a>
                                                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="showReplaceModal({{ $document->id }}, '{{ $document->document_type_name }}', '{{ $document->file_name }}')">
                                                                <i class="fas fa-sync"></i> Replace
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteDocument({{ $document->id }}, '{{ $document->document_type_name }}')">
                                                                <i class="fas fa-trash"></i> Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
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
                                                           name="documents[]" accept=".pdf,.jpg,.jpeg,.png" onchange="previewNewDocument(this)">
                                                    <div class="file-preview mt-1" style="display: none;">
                                                        <small class="text-success"></small>
                                                    </div>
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
                                    <small class="text-muted d-block mt-1">{{ $stateAdmin->stateAdminDocuments && $stateAdmin->stateAdminDocuments->count() > 0 ? 'Upload additional documents (will be added to existing ones)' : 'Upload documents' }} (PDF, JPEG, PNG - Max: 5MB each)</small>
                                    @error('documents.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', $stateAdmin->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $stateAdmin->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ old('status', $stateAdmin->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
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
                                                <option value="{{ $role->id }}" 
                                                    {{ old('role_id', $stateAdmin->role_id) == $role->id ? 'selected' : '' }}>
                                                    {{ $role->display_name }} ({{ $role->permissions->count() }} permissions)
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">
                                            Current: 
                                            @if($stateAdmin->role)
                                                <strong>{{ $stateAdmin->role->display_name }}</strong>
                                            @elseif(!empty($stateAdmin->permissions))
                                                <span class="text-info">Individual Permissions ({{ count($stateAdmin->permissions) }})</span>
                                            @else
                                                <span class="text-warning">No role assigned</span>
                                            @endif
                                        </small>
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
                                                               {{ in_array($permission->id, old('permissions', $adminPermissions)) ? 'checked' : '' }}>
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
                                <i class="fas fa-save me-2"></i>Update Federation Admin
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
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Admin Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="admin-avatar mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            {{ strtoupper(substr($stateAdmin->name, 0, 1)) }}
                        </div>
                        <h6>{{ $stateAdmin->name }}</h6>
                        <span class="badge bg-info">Federation Administrator</span>
                    </div>
                    
                    <hr>
                    
                    <div class="small">
                        <div class="mb-2">
                            <strong>Current State:</strong> 
                            @if($stateAdmin->state_id)
                                {{ $stateAdmin->getStateName() }}
                            @else
                                <span class="text-muted">Not assigned</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <strong>Status:</strong> {!! $stateAdmin->status_badge !!}
                        </div>
                        <div class="mb-2">
                            <strong>Created:</strong> {{ $stateAdmin->created_at->format('M d, Y') }}
                        </div>
                        @if($stateAdmin->unique_id)
                            <div class="mb-2">
                                <strong>Unique ID:</strong> {{ $stateAdmin->unique_id }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Replace Document Modal -->
<div class="modal fade" id="replaceDocumentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Replace Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="replaceDocumentForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Current Document: <span id="currentDocumentName" class="fw-bold"></span></label>
                    </div>
                    <div class="mb-3">
                        <label for="replaceFile" class="form-label">Select New File</label>
                        <input type="file" class="form-control" id="replaceFile" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Allowed: PDF, JPEG, PNG (Max: 5MB)</small>
                    </div>
                    <div id="replacePreview" class="mb-3" style="display: none;">
                        <label class="form-label">Preview:</label>
                        <div id="replacePreviewContent"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <span class="spinner-border spinner-border-sm d-none me-2"></span>
                        Replace Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection

@push('styles')
<style>
.document-item {
    transition: all 0.3s ease;
}
.document-item:hover {
    background-color: #f8f9fa;
    border-color: #dee2e6 !important;
}
.file-preview {
    font-size: 0.875rem;
}
.btn-group .btn {
    border-radius: 0.25rem;
    margin-left: 2px;
}
.document-type {
    color: #495057;
}
.document-filename {
    font-style: italic;
}
</style>
@endpush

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
    const stateSelect = document.getElementById('state');
    const nameInput = document.getElementById('name');
    
    const states = {
        'andhra-pradesh': 'Andhra Pradesh',
        'arunachal-pradesh': 'Arunachal Pradesh',
        'assam': 'Assam',
        'bihar': 'Bihar',
        'chhattisgarh': 'Chhattisgarh',
        'goa': 'Goa',
        'gujarat': 'Gujarat',
        'haryana': 'Haryana',
        'himachal-pradesh': 'Himachal Pradesh',
        'jharkhand': 'Jharkhand',
        'karnataka': 'Karnataka',
        'kerala': 'Kerala',
        'madhya-pradesh': 'Madhya Pradesh',
        'maharashtra': 'Maharashtra',
        'manipur': 'Manipur',
        'meghalaya': 'Meghalaya',
        'mizoram': 'Mizoram',
        'nagaland': 'Nagaland',
        'odisha': 'Odisha',
        'punjab': 'Punjab',
        'rajasthan': 'Rajasthan',
        'sikkim': 'Sikkim',
        'tamil-nadu': 'Tamil Nadu',
        'telangana': 'Telangana',
        'tripura': 'Tripura',
        'uttar-pradesh': 'Uttar Pradesh',
        'uttarakhand': 'Uttarakhand',
        'west-bengal': 'West Bengal',
        'delhi': 'Delhi',
        'jammu-kashmir': 'Jammu & Kashmir',
        'ladakh': 'Ladakh',
        'chandigarh': 'Chandigarh',
        'dadra-nagar-haveli': 'Dadra & Nagar Haveli',
        'daman-diu': 'Daman & Diu',
        'lakshadweep': 'Lakshadweep',
        'puducherry': 'Puducherry',
        'andaman-nicobar': 'Andaman & Nicobar Islands'
    };
    
    function toTitleCase(str) {
        return str.toLowerCase().split(' ').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1)
        ).join(' ');
    }
    
    // Federation data
    const federations = {
        @foreach($federations as $federation)
            {{ $federation->id }}: '{{ $federation->name }}',
        @endforeach
    };
    
    // Auto-generate name when federation changes
    const federationSelect = document.getElementById('federation_id');
    federationSelect.addEventListener('change', function() {
        const selectedFederationId = this.value;
        if (selectedFederationId && federations[selectedFederationId]) {
            nameInput.value = federations[selectedFederationId];
        }
    });
    
    // Auto-generate name when state changes
    stateSelect.addEventListener('change', function() {
        const selectedState = this.value;
        if (selectedState) {
            const stateName = states[selectedState];
            const currentName = nameInput.value;
            
            // If current name contains any state name, replace it
            let newName = stateName;
            let foundState = false;
            
            // Check if current name contains any state name
            for (const [key, name] of Object.entries(states)) {
                if (currentName.includes(name)) {
                    // Replace the state name with new one, preserve other words but remove 'Admin'
                    let remainingWords = currentName.replace(name, '').replace(/\bAdmin\b/gi, '').trim();
                    newName = remainingWords ? `${stateName} ${remainingWords}` : stateName;
                    foundState = true;
                    break;
                }
            }
            
            // If no state found in current name, generate default format
            if (!foundState) {
                if (currentName.trim() === '' || currentName.includes('Association') || currentName.includes('Admin')) {
                    newName = stateName;
                } else {
                    // Keep existing name but add state at beginning and remove Admin
                    let cleanName = currentName.replace(/\bAdmin\b/gi, '').trim();
                    newName = cleanName ? `${stateName} ${cleanName}` : stateName;
                }
            }
            
            nameInput.value = newName;
        }
    });
    
    // Apply title case formatting when user types
    nameInput.addEventListener('blur', function() {
        if (this.value.trim()) {
            this.value = toTitleCase(this.value.trim());
        }
    });
    
    // Initialize form state based on current permissions
    @if(isset($usingIndividualPermissions) && $usingIndividualPermissions)
        // Using individual permissions - disable role dropdown and enable checkboxes
        roleSelect.value = '';
        permissionCheckboxes.forEach(checkbox => {
            checkbox.disabled = false;
        });
    @elseif($stateAdmin->role_id)
        // Using role - disable permission checkboxes
        permissionCheckboxes.forEach(checkbox => {
            checkbox.disabled = true;
        });
    @endif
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
                <input type="file" class="form-control form-control-sm" name="documents[]" accept=".pdf,.jpg,.jpeg,.png" onchange="previewNewDocument(this)">
                <div class="file-preview mt-1" style="display: none;">
                    <small class="text-success"></small>
                </div>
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

// Document management functions
let currentDocumentId = null;
const replaceModal = new bootstrap.Modal(document.getElementById('replaceDocumentModal'));

function showReplaceModal(documentId, documentType, fileName) {
    currentDocumentId = documentId;
    document.getElementById('currentDocumentName').textContent = `${documentType} - ${fileName}`;
    document.getElementById('replaceFile').value = '';
    document.getElementById('replacePreview').style.display = 'none';
    replaceModal.show();
}

function deleteDocument(documentId, documentType) {
    if (!confirm(`Are you sure you want to delete the ${documentType} document? This action cannot be undone.`)) {
        return;
    }
    
    fetch(`/admin/federation-admins/documents/${documentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`[data-document-id="${documentId}"]`).remove();
            showAlert('success', data.message);
            updateDocumentCount();
        } else {
            showAlert('danger', data.message || 'Error deleting document');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Error deleting document');
    });
}

// Handle replace document form
document.getElementById('replaceDocumentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const spinner = submitBtn.querySelector('.spinner-border');
    
    submitBtn.disabled = true;
    spinner.classList.remove('d-none');
    
    fetch(`/admin/federation-admins/{{ $stateAdmin->id }}/documents/${currentDocumentId}/replace`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the document item in the DOM
            const documentItem = document.querySelector(`[data-document-id="${currentDocumentId}"]`);
            documentItem.querySelector('.document-filename').textContent = data.document.file_name;
            documentItem.querySelector('.btn-outline-primary').href = data.document.view_url;
            documentItem.querySelector('.btn-outline-success').href = data.document.download_url;
            
            replaceModal.hide();
            showAlert('success', data.message);
        } else {
            showAlert('danger', data.message || 'Error replacing document');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('danger', 'Error replacing document');
    })
    .finally(() => {
        submitBtn.disabled = false;
        spinner.classList.add('d-none');
    });
});

// File preview for replace
document.getElementById('replaceFile').addEventListener('change', function() {
    const file = this.files[0];
    const preview = document.getElementById('replacePreview');
    const previewContent = document.getElementById('replacePreviewContent');
    
    if (file) {
        preview.style.display = 'block';
        previewContent.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-file-${file.type.includes('pdf') ? 'pdf' : 'image'} fa-2x me-2 text-primary"></i>
                <div>
                    <div class="fw-bold">${file.name}</div>
                    <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                </div>
            </div>
        `;
    } else {
        preview.style.display = 'none';
    }
});

function showAlert(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show`;
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('.container-fluid').insertBefore(alert, document.querySelector('.row'));
    setTimeout(() => alert.remove(), 5000);
}

function updateDocumentCount() {
    const existingDocs = document.getElementById('existing-documents');
    const count = existingDocs.querySelectorAll('.document-item').length;
    const header = existingDocs.querySelector('h6');
    if (count === 0) {
        existingDocs.style.display = 'none';
    } else {
        header.textContent = `Existing Documents (${count})`;
    }
}

function previewNewDocument(input) {
    const preview = input.parentElement.querySelector('.file-preview');
    const previewText = preview.querySelector('small');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        previewText.innerHTML = `<i class="fas fa-file-${file.type.includes('pdf') ? 'pdf' : 'image'} me-1"></i>${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection