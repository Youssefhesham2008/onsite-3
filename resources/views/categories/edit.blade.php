    @extends('layouts.admin-layout')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endpush
@section('title', 'Edit Category')
@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="fas fa-edit me-2"></i> Edit Category</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Categories
            </a>
            <form action="{{ route('categories.destroy', $category) }}" 
                  method="POST" 
                  class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this category?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-trash me-2"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('categories.update', $category) }}" 
                      class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold mb-2">
                            <i class="fas fa-tag me-2"></i>Category Name
                        </label>
                        
                        @error('name')
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <div>{{ $message }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @enderror
                        
                        <input type="text" 
                               name="name" 
                               id="name"
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               placeholder="Enter category name"
                               value="{{ old('name', $category->name ?? '') }}"
                               required>
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Update the category name. Changes will be reflected immediately in the menu.
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2">
                            <i class="fas fa-link me-2"></i>Category Slug
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-muted border-end-0">
                                /category/
                            </span>
                            <input type="text" 
                                   class="form-control border-start-0 bg-transparent" 
                                   value="{{ $category->slug }}" 
                                   readonly
                                   style="cursor: not-allowed;">
                        </div>
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Slug is automatically generated from the name and cannot be edited.
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-success px-4 py-2">
                            <i class="fas fa-save me-2"></i> Update Category
                        </button>
                        
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4 py-2">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
            
            <div class="col-lg-4 mt-3">
                <div class="card bg-dark border-0">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-info-circle me-2"></i>Category Information
                        </h5>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Created</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-plus text-info me-2"></i>
                                <span>{{ $category->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Last Updated</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-history text-warning me-2"></i>
                                <span>{{ $category->updated_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Status</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-circle text-success me-2"></i>
                                <span>Active</span>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <small class="text-muted d-block mb-2">Quick Actions</small>
                            <div class="d-grid gap-2">
                                <a href="{{ route('categories.create') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-2"></i> Add New Category
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Form validation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
    
    // Auto-focus on input field
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('name').focus();
        document.getElementById('name').select();
    });
</script>
@endsection