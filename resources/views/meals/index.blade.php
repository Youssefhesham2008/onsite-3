@extends('layouts.admin-layout')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="fas fa-utensils me-2"></i> Meals</h2>
        <a href="{{ route('meals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Add Meal
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    <div>{{ session('success') }}</div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($meals->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-hamburger me-1"></i> Name</th>
                        <th><i class="fas fa-dollar-sign me-1"></i> Price</th>
                        <th><i class="fas fa-list me-1"></i> Category</th>
                        <th><i class="fas fa-image me-1"></i> Image</th>
                        <th><i class="fas fa-cogs me-1"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($meals as $meal)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-utensil-spoon text-warning me-2"></i>
                                <strong>{{ $meal->name }}</strong>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success p-2">
                                ${{ number_format($meal->price, 2) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary p-2">
                                <i class="fas fa-tag me-1"></i> {{ $meal->category->name }}
                            </span>
                        </td>
                        <td>
                            @if($meal->image)
                            <div class="meal-image-container">
                                <img src="{{ asset('storage/' . $meal->image) }}" 
                                     alt="{{ $meal->name }}" 
                                     class="img-thumbnail"
                                     width="80"
                                     height="80"
                                     style="object-fit: cover; border-radius: 8px;">
                            </div>
                            @else
                            <span class="text-muted">
                                <i class="fas fa-image-slash"></i> No image
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('meals.edit', $meal) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                <form action="{{ route('meals.destroy', $meal) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" 
                                            onclick="return confirm('Are you sure you want to delete this meal?')">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
            <h4 class="text-muted mb-3">No meals found</h4>
            <p class="text-muted mb-4">Get started by adding your first meal to the menu.</p>
            <a href="{{ route('meals.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add First Meal
            </a>
        </div>
        @endif
    </div>
</div>


@endsection