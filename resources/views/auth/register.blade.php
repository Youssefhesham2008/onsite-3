<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Restaurant Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        [data-bs-theme="dark"] {
            --bs-body-bg: #0f0f1a;
            --bs-body-color: #e9ecef;
            --card-bg: #1a1a2e;
        }
        
        [data-bs-theme="light"] {
            --bs-body-bg: #f8f9fa;
            --bs-body-color: #212529;
            --card-bg: #ffffff;
        }
        
        body {
            background: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
          
        }
        
        .register-container {
            width: 100%;
            max-width: 400px;
        }
        
        .register-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .register-header h2 {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--bs-body-color);
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }
        
        [data-bs-theme="light"] .form-control {
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid #dee2e6;
        }
        
        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
            color: var(--bs-body-color);
        }
        
        .btn-register {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            transition: transform 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .alert-danger {
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.2);
            border-radius: 8px;
            color: #f87171;
            padding: 0.75rem;
            margin-top: 0.5rem;
        }
        
        .login-link {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .login-link:hover {
            text-decoration: underline;
        }
        
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
        }
        
        .theme-toggle-btn {
            background: var(--primary-gradient);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .password-strength {
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
        
        .strength-weak {
            color: #ef4444;
        }
        
        .strength-medium {
            color: #f59e0b;
        }
        
        .strength-strong {
            color: #10b981;
        }
    </style>
</head>
<body>
    <!-- Theme Toggle -->
    <div class="theme-toggle">
        <button class="theme-toggle-btn" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <div class="register-container">
        <div class="register-card">
            <!-- Register Header -->
            <div class="register-header">
                <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                <h2>Create Account</h2>
                <p class="text-muted">Join Restaurant Admin</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-1"></i> Full Name
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus
                           placeholder="Enter your full name">
                    
                    @error('name')
                    <div class="alert-danger">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1"></i> Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" 
                           required
                           placeholder="Enter your email">
                    
                    @error('email')
                    <div class="alert-danger">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i> Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           required
                           placeholder="Create a password"
                           onkeyup="checkPasswordStrength(this.value)">
                    
                    <div id="passwordStrength" class="password-strength"></div>
                    
                    @error('password')
                    <div class="alert-danger">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock me-1"></i> Confirm Password
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                           required
                           placeholder="Confirm your password">
                    
                    @error('password_confirmation')
                    <div class="alert-danger">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-register mb-3">
                    <i class="fas fa-user-plus me-2"></i> Create Account
                </button>

                <!-- Login Link -->
                <div class="text-center">
                    <p class="text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="login-link">
                            Sign in here
                        </a>
                    </p>
                </div>
            </form>
        </div>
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
        
        // Password Strength Checker
        function checkPasswordStrength(password) {
            const strengthElement = document.getElementById('passwordStrength');
            let strength = 0;
            let tips = "";
            
            // Check password length
            if (password.length >= 8) {
                strength += 1;
            } else {
                tips += "Make the password at least 8 characters. ";
            }
            
            // Check for mixed case
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) {
                strength += 1;
            } else {
                tips += "Use both lowercase and uppercase letters. ";
            }
            
            // Check for numbers
            if (password.match(/\d/)) {
                strength += 1;
            } else {
                tips += "Include at least one number. ";
            }
            
            // Check for special characters
            if (password.match(/[^a-zA-Z\d]/)) {
                strength += 1;
            } else {
                tips += "Include at least one special character. ";
            }
            
            // Display results
            if (strength === 0) {
                strengthElement.innerHTML = "";
                strengthElement.className = "password-strength";
            } else if (strength < 3) {
                strengthElement.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Weak password';
                strengthElement.className = "password-strength strength-weak";
            } else if (strength === 3) {
                strengthElement.innerHTML = '<i class="fas fa-check-circle me-1"></i> Medium password';
                strengthElement.className = "password-strength strength-medium";
            } else {
                strengthElement.innerHTML = '<i class="fas fa-shield-alt me-1"></i> Strong password';
                strengthElement.className = "password-strength strength-strong";
            }
            
            // Show tips if password exists but is weak
            if (password.length > 0 && strength < 3) {
                strengthElement.innerHTML += '<br><small>' + tips + '</small>';
            }
        }
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                setTheme(e.matches ? 'dark' : 'light');
            }
        });
    </script>
</body>
</html>