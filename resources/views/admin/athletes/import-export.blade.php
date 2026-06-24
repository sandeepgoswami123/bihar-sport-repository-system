@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Import/Export Users</h1>
        <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Users
        </a>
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

    <div class="row">
        <!-- Export Section -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-download me-2"></i>Export Users
                    </h6>
                </div>
                <div class="card-body">
                    <p>Download all athletes data in Excel format.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.athlete-management.athletes.export') }}" class="btn btn-success">
                            <i class="fas fa-file-excel me-2"></i>Download Excel File
                        </a>
                        <small class="text-muted">
                            Includes: ID, Name, Email, Role, Status, KYC Status, Approval Status, Google Connection, Timestamps
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Import Section -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-upload me-2"></i>Import Users
                    </h6>
                </div>
                <div class="card-body">
                    <p>Upload Excel file to create multiple athletes at once.</p>
                    
                    <form method="POST" action="{{ route('admin.athlete-management.athletes.import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Select Excel File</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                   name="file" accept=".xlsx,.xls,.csv" required>
                            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Supported: .xlsx, .xls, .csv (Max: 2MB)</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i>Import Users
                            </button>
                            <a href="{{ route('admin.athlete-management.athletes.template') }}" class="btn btn-outline-info">
                                <i class="fas fa-file-download me-2"></i>Download Template
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructions -->
    <div class="card shadow">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-info-circle me-2"></i>Import Instructions
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Required Columns:</h6>
                    <ul>
                        <li><strong>Name</strong> - Full name of the athlete</li>
                        <li><strong>Email</strong> - Unique email address</li>
                    </ul>
                    
                    <h6>Optional Columns:</h6>
                    <ul>
                        <li><strong>Password</strong> - Athlete password (default: auto-generated)</li>
                        <li><strong>Role</strong> - athlete or super_admin (default: athlete)</li>
                        <li><strong>Status</strong> - active, inactive, suspended (default: active)</li>
                        <li><strong>KYC Status</strong> - pending, verified, failed (default: pending)</li>
                        <li><strong>Approved</strong> - true or false (default: false)</li>
                    </ul>
                </div>
                
                <div class="col-md-6">
                    <h6>Sample Data:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Sample data rows will appear here -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="alert alert-warning">
                        <small>
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Note:</strong> Duplicate emails will be skipped. 
                            All imported athletes will have verified email status.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection