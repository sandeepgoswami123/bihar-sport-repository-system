@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Import/Export Athletes</h1>
        <a href="{{ route('admin.athlete-management.athletes') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Athletes
        </a>
    </div>

    <div class="row">
        @if(\App\Services\AuthService::hasPermission('users.create'))
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Import Athletes</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.athlete-management.athletes.import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Select Excel File</label>
                            <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv" required>
                            <div class="form-text">Supported formats: .xlsx, .xls, .csv (Max: 2MB)</div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Import Athletes
                        </button>
                    </form>
                    <hr>
                    <a href="{{ route('admin.athlete-management.athletes.template') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-download me-2"></i>Download Template
                    </a>
                </div>
            </div>
        </div>
        @endif
        
        @if(\App\Services\AuthService::hasPermission('users.view'))
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Export Athletes</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">Export user data to Excel format.</p>
                    <a href="{{ route('admin.athlete-management.athletes.export') }}" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>Export All Athletes
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection