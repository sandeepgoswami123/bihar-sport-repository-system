@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1>Edit Permission</h1>
    
    <form method="POST" action="{{ route('admin.permissions.update', $permission) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $permission->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Display Name</label>
                    <input type="text" name="display_name" class="form-control" value="{{ $permission->display_name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Module</label>
                    <select name="module" class="form-control" required>
                        @foreach($modules as $module)
                        <option value="{{ $module }}" {{ $permission->module == $module ? 'selected' : '' }}>{{ ucfirst($module) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $permission->description }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Permission</button>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection