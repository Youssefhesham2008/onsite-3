<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        [data-bs-theme="dark"] {
            --bs-body-bg: #0f0f1a;
            --bs-body-color: #e9ecef;
            --card-bg: #1a1a2e;
            --hover-bg: #2d2d44;
        }
        
        [data-bs-theme="light"] {
            --bs-body-bg: #f8f9fa;
            --bs-body-color: #212529;
            --card-bg: #ffffff;
            --hover-bg: #f1f3f4;
        }
        
        body {
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding-bottom: 3rem;
        }
        
        /* Navbar */
        .main-navbar {
            background: var(--card-bg);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-top: 2rem;
        }
        
        .page-header h2 {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        /* Category Filters */
        .category-filters {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 3rem;
        }
        
        .category-btn {
            background: var(--card-bg);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: var(--bs-body-color);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .category-btn:hover,
        .category-btn.active {
            background: var(--primary-gradient);
            border-color: transparent;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        [data-bs-theme="light"] .category-btn {
            border: 2px solid #dee2e6;
        }
        
        /* Meal Cards */
        .meal-card {
            background: var(--card-bg);
            border: none;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .meal-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .meal-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        [data-bs-theme="light"] .meal-image {
            border-bottom: 1px solid #dee2e6;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .meal-title {
            font-weight: 600;
            margin-bottom: 0.75rem;
            font-size: 1.25rem;
        }
        
        .meal-description {
            color: #adb5bd;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        [data-bs-theme="light"] .meal-description {
            color: #6c757d;
        }
        
        .meal-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #10b981;
            margin-bottom: 0.5rem;
        }
        
        .meal-category {
            display: inline-block;
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* Theme Toggle */
        .theme-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .theme-toggle-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-gradient);
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .theme-toggle-btn:hover {
            transform: scale(1.1) rotate(15deg);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #adb5bd;
            margin-bottom: 1.5rem;
        }
        
        /* Footer */
        .main-footer {
            background: var(--card-bg);
            padding: 2rem 0;
            margin-top: 4rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        [data-bs-theme="light"] .main-footer {
            border-top: 1px solid #dee2e6;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 2rem;
            }
            
            .category-filters {
                gap: 0.25rem;
            }
            
            .category-btn {
                padding: 0.4rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="main-navbar navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-utensils me-2"></i>Restaurant
            </a>
            <div class="ms-auto">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-cog me-1"></i>Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h2><i class="fas fa-utensils me-2"></i>Our Menu</h2>
            <p class="lead text-muted">Delicious meals prepared with love</p>
        </div>

        <!-- Category Filters -->
        <div class="category-filters">
            @foreach($categories as $category)
                <a href="{{ route('category.filter', $category->id) }}" 
                   class="category-btn {{ request()->routeIs('category.filter') && request()->route('id') == $category->id ? 'active' : '' }}">
                    <i class="fas fa-tag me-1"></i>{{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('home') }}" class="category-btn {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fas fa-list me-1"></i>Show All
            </a>
        </div>

        <!-- Meals Grid -->
        <div class="row">
            @forelse($meals as $meal)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="meal-card">
                        @if($meal->image)
                            <img src="{{ asset('storage/' . $meal->image) }}" 
                                 class="meal-image" 
                                 alt="{{ $meal->name }}"
                                 loading="lazy">
                        @else
                            <div class="meal-image d-flex align-items-center justify-content-center bg-dark">
                                <i class="fas fa-utensils fa-3x text-muted"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h5 class="meal-title">{{ $meal->name }}</h5>
                            <p class="meal-description">{{ Str::limit($meal->description, 100) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="meal-price">${{ number_format($meal->price, 2) }}</div>
                                    <span class="meal-category">
                                        <i class="fas fa-tag me-1"></i>{{ $meal->category->name }}
                                    </span>
                                </div>
                                <button class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus me-1"></i>Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fas fa-utensils"></i>
                        <h3 class="mb-3">No meals available</h3>
                        <p class="text-muted mb-4">
                            @if(request()->routeIs('category.filter'))
                                No meals found in this category.
                            @else
                                No meals available at the moment.
                            @endif
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Back to All Meals
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3"><i class="fas fa-utensils me-2"></i>Restaurant</h5>
                    <p class="text-muted mb-0">Serving delicious meals since 2024</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="text-muted">
                        <i class="fas fa-phone me-2"></i> (123) 456-7890
                        <br>
                        <i class="fas fa-envelope me-2"></i> info@restaurant.com
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Theme Toggle -->
    <div class="theme-toggle">
        <button class="theme-toggle-btn" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');
        
        const getPreferredTheme = () => {
            const storedTheme = localStorage.getItem('theme');
            if (storedTheme) return storedTheme;
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        };
        
        const setTheme = (theme) => {
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('theme', theme);
            themeIcon.className = theme === 'dark' ? 'fas fa-moon' : 'fas fa-sun';
        };
        
        setTheme(getPreferredTheme());
        
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                setTheme(e.matches ? 'dark' : 'light');
            }
        });
        
        // Update active category based on URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = window.location.href;
            const categoryLinks = document.querySelectorAll('.category-btn');
            
            categoryLinks.forEach(link => {
                if (link.href === currentUrl) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>