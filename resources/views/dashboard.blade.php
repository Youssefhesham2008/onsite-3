@extends('layouts.admin-layout')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush
@section('title', 'Dashboard')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2><i class="fas fa-tachometer-alt me-2"></i> Dashboard Overview</h2>
        <span class="text-muted">Today: {{ date('F d, Y') }}</span>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card-1">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Categories</h6>
                        <h3 class="mb-0">{{ $categories  }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-list text-primary fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card stat-card-2">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Meals</h6>
                        <h3 class="mb-0">{{ $meals}}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-utensils text-success fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card stat-card-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Orders</h6>
                        <h3 class="mb-0">{{ $orders_count ?? 0 }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-shopping-cart text-warning fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .page-header h2 {
        margin: 0;
        font-weight: 600;
        color: #e9ecef;
        font-size: 1.75rem;
    }
    
    [data-bs-theme="light"] .page-header {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    [data-bs-theme="light"] .page-header h2 {
        color: #212529;
    }
    
    .card {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }
    
    [data-bs-theme="light"] .card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .stat-card-1 {
        border-left: 4px solid #667eea;
    }
    
    .stat-card-2 {
        border-left: 4px solid #10b981;
    }
    
    .stat-card-3 {
        border-left: 4px solid #f59e0b;
    }
    
    h3.mb-0 {
        font-size: 2.5rem;
        font-weight: 700;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
            flex-direction: column;
            align-items: flex-start !important;
        }
        
        .page-header h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        h3.mb-0 {
            font-size: 2rem;
        }
    }
</style>
@endsection