<!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Admin Dashboard')</title>

        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <!-- Global Style -->
        
            <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <!-- Page Styles -->
        @stack('styles')
    </head>

    <body>
        <!-- Header -->
        <header class="main-header">
            <div class="container-fluid h-100">
                <div class="row h-100 align-items-center">
                    <div class="col-auto">
                        <!-- Mobile Toggle -->
                        <button class="sidebar-toggle" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>

                        <!-- Brand -->
                        <div class="d-flex align-items-center text">
                            <i class="fas fa-utensils text-warning me-2"></i>
                            <h4 class="mb-0">Restaurant Admin</h4>
                        </div>
                    </div>

                    <div class="col"></div> <!-- Spacer -->

                    <div class="col-auto">
                        <!-- Theme Toggle -->
                        <button class="theme-toggle-btn" id="themeToggle">
                            <i class="fas fa-moon"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <nav class="sidebar " id="sidebar">
            <div class="sidebar-header">
                <h3>Restaurant</h3>
                <div class="subtitle">Admin Dashboard</div>
            </div>

            <div class="nav-links">
                <div class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('categories.index') }}"
                        class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fas fa-list"></i> Categories
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('meals.index') }}"
                        class="nav-link {{ request()->routeIs('meals.*') ? 'active' : '' }}">
                        <i class="fas fa-utensils"></i> Meals
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="content-wrapper" id="contentWrapper">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="main-footer">
            <div class="container-fluid h-100">
                <div class="row h-100 align-items-center">
                    <div class="col">
                        <div class="text-muted small">
                            <i class="fas fa-copyright me-1"></i>
                            2024 Restaurant Admin
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="text-muted small">
                            <i class="fas fa-user me-1"></i>
                            Admin Panel
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

            // Mobile Sidebar Toggle
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');

            sidebarToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                sidebar.classList.toggle('active');

                // Update toggle icon
                const icon = sidebarToggle.querySelector('i');
                icon.className = sidebar.classList.contains('active') ? 'fas fa-times' : 'fas fa-bars';
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', (e) => {
                if (window.innerWidth <= 768 &&
                    !sidebar.contains(e.target) &&
                    !sidebarToggle.contains(e.target) &&
                    sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                    sidebarToggle.querySelector('i').className = 'fas fa-bars';
                }
            });

            // Active link management
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function () {
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');

                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('active');
                        sidebarToggle.querySelector('i').className = 'fas fa-bars';
                    }
                });
            });

            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    setTheme(e.matches ? 'dark' : 'light');
                }
            });

            // Prevent horizontal scroll
            document.body.style.overflowX = 'hidden';
            window.addEventListener('resize', () => {
                document.body.style.overflowX = 'hidden';
            });
        </script>
    </body>

    </html>