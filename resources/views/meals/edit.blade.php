@extends('layouts.admin-layout')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endpush
@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="fas fa-edit me-2"></i> Edit Meal</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('meals.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Meals
            </a>
            <form action="{{ route('meals.destroy', $meal) }}" 
                  method="POST" 
                  class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this meal?')">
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
        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <form method="POST" action="{{ route('meals.update', $meal) }}" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <!-- Meal Name -->
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold mb-2">
                            <i class="fas fa-hamburger me-2"></i>Meal Name
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name"
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               placeholder="Enter meal name"
                               value="{{ old('name', $meal->name) }}"
                               required>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold mb-2">
                            <i class="fas fa-align-left me-2"></i>Description
                        </label>
                        <textarea name="description" 
                                  id="description"
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="4"
                                  placeholder="Describe the meal..."
                                  >{{ old('description', $meal->description) }}</textarea>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <label for="price" class="form-label fw-bold mb-2">
                            <i class="fas fa-dollar-sign me-2"></i>Price
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark text-muted">$</span>
                            <input type="number" 
                                   name="price" 
                                   id="price"
                                   class="form-control @error('price') is-invalid @enderror" 
                                   placeholder="0.00"
                                   step="0.01"
                                   min="0"
                                   value="{{ old('price', $meal->price) }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Category -->
                    <div class="mb-4">
                        <label for="category_id" class="form-label fw-bold mb-2">
                            <i class="fas fa-list me-2"></i>Category
                        </label>
                        <select name="category_id" 
                                id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $meal->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Current Image -->
                    @if($meal->image)
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2">
                            <i class="fas fa-image me-2"></i>Current Image
                        </label>
                        <div class="current-image-container text-center">
                            <img src="{{ asset('storage/' . $meal->image) }}" 
                                 alt="{{ $meal->name }}" 
                                 class="img-thumbnail mb-2"
                                 style="max-height: 150px; border-radius: 8px;">
                            <div class="text-muted small">
                                <i class="fas fa-info-circle me-1"></i>
                                Current meal image
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- New Image Upload -->
                    <div class="mb-4">
                        <label for="image" class="form-label fw-bold mb-2">
                            <i class="fas fa-sync-alt me-2"></i>Update Image (Optional)
                        </label>
                        <div class="image-upload-area @error('image') border-danger @enderror" 
                             id="imageUploadArea">
                            <div class="text-center py-4">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                <p class="mb-2">Click to upload new image</p>
                                <small class="text-muted">JPG, PNG, WEBP (Max 2MB)</small>
                            </div>
                            <input type="file" 
                                   name="image" 
                                   id="image"
                                   class="d-none"
                                   accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="preview-container mt-3 d-none" id="imagePreview">
                            <img id="previewImage" class="img-thumbnail" 
                                 style="max-height: 150px; border-radius: 8px;">
                            <button type="button" class="btn btn-sm btn-danger mt-2" id="removeImage">
                                <i class="fas fa-times me-1"></i> Remove
                            </button>
                        </div>
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Leave empty to keep current image. New image will replace the existing one.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex gap-3 mt-4">
                <button type="submit" class="btn btn-success px-4 py-2">
                    <i class="fas fa-save me-2"></i> Update Meal
                </button>
                
                <a href="{{ route('meals.index') }}" class="btn btn-outline-secondary px-4 py-2">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>



<script>
    // Image upload preview
    document.addEventListener('DOMContentLoaded', function() {
        const imageUploadArea = document.getElementById('imageUploadArea');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const removeImageBtn = document.getElementById('removeImage');
        
        // Click on upload area to trigger file input
        if (imageUploadArea) {
            imageUploadArea.addEventListener('click', function() {
                imageInput.click();
            });
        }
        
        // Handle file selection
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size must be less than 2MB');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        imagePreview.classList.remove('d-none');
                        imageUploadArea.style.display = 'none';
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Remove image
        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function() {
                imageInput.value = '';
                imagePreview.classList.add('d-none');
                imageUploadArea.style.display = 'block';
            });
        }
        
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
        
        // Auto-focus and select name field
        const nameField = document.getElementById('name');
        if (nameField) {
            nameField.focus();
            nameField.select();
        }
    });
</script>
@endsection