@extends('layouts.admin-layout')
@section('title', 'Create Category')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/create.css') }}">
@endpush
@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="fas fa-plus-circle me-2"></i> Add New Category</h2>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Categories
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}" class="needs-validation" novalidate>
            @csrf
            
            <div class="mb-4">
                <label for="name" class="form-label fw-bold mb-2">
                    <i class="fas fa-tag me-2"></i>Category Name
                </label>
                
                @error('name')
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div>{{ $message }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @enderror
                
                <input type="text" 
                       name="name" 
                       id="name"
                       class="form-control form-control-lg @error('name') is-invalid @enderror" 
                       placeholder="Enter category name (e.g., Appetizers, Main Course)"
                       value="{{ old('name') }}"
                       required>
                <div class="form-text mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    Enter a descriptive name for your category. This will be displayed in the menu.
                </div>
            </div>
            
            <div class="d-flex gap-3">
                <button class="btn btn-success px-4 py-2" type="submit">
                    <i class="fas fa-save me-2"></i> Save Category
                </button>
                
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4 py-2">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>




@endsection