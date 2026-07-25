<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – Clinic Visiting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a2540 0%, #0f6fcd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        .register-card {
            width: 100%;
            max-width: 480px;
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        .register-header {
            background: linear-gradient(135deg, #1a2540, #0f6fcd);
            color: #fff;
            border-radius: 16px 16px 0 0;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
        }
        .register-header h4 {
            font-weight: 700;
            margin-bottom: .25rem;
        }
        .register-header p {
            opacity: .8;
            font-size: .9rem;
        }
        .register-body {
            padding: 2rem;
        }
        .btn-register {
            background: #0f6fcd;
            border: none;
            padding: .75rem;
            font-weight: 600;
        }
        .btn-register:hover {
            background: #0a5aab;
        }
        .form-divider {
            text-align: center;
            margin: 1.5rem 0;
            position: relative;
        }
        .form-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #dee2e6;
        }
        .form-divider span {
            background: white;
            padding: 0 .75rem;
            position: relative;
            color: #6c757d;
            font-size: .85rem;
        }
        .role-description {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
<div class="card register-card">
    <div class="register-header">
        <i class="bi bi-hospital fs-1 mb-2 d-block"></i>
        <h4>Create Account</h4>
        <p>Join Clinic Visiting System</p>
    </div>
    <div class="register-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" placeholder="John Doe" required autofocus>
                </div>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" placeholder="john@example.com" required>
                </div>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
    <label class="form-label fw-semibold">Password</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-lock"></i>
        </span>

        <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="••••••••"
            required
            minlength="8">

        <button
            type="button"
            class="btn btn-outline-secondary"
            id="togglePassword">
            <i class="bi bi-eye"></i>
        </button>
    </div>

    <small class="text-muted">Minimum 8 characters</small>

    @error('password')
        <small class="text-danger d-block">{{ $message }}</small>
    @enderror
</div>

            <div class="mb-3">
    <label class="form-label fw-semibold">Confirm Password</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-lock"></i>
        </span>

        <input
            type="password"
            id="confirmPassword"
            name="password_confirmation"
            class="form-control"
            placeholder="••••••••"
            required
            minlength="8">

        <buttongit
            type="button"
            class="btn btn-outline-secondary"
            id="toggleConfirmPassword">
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Register As</label>
                <div class="role-selection">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="role" id="role_patient" 
                               value="patient" {{ old('role', 'patient') === 'patient' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="role_patient">
                            <i class="bi bi-person-badge"></i> Patient
                        </label>
                        <div class="role-description ms-4">
                            Book appointments and manage your visits
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="role" id="role_doctor" 
                               value="doctor" {{ old('role') === 'doctor' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="role_doctor">
                            <i class="bi bi-hospital"></i> Doctor
                        </label>
                        <div class="role-description ms-4">
                            Manage patient appointments (requires admin approval)
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="role" id="role_receptionist" 
                               value="receptionist" {{ old('role') === 'receptionist' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="role_receptionist">
                            <i class="bi bi-telephone"></i> Receptionist
                        </label>
                        <div class="role-description ms-4">
                            Assist with scheduling and patient check-ins
                        </div>
                    </div>
                </div>
                @error('role')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-register w-100 text-white">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>

            <div class="form-divider">
                <span>Already have an account?</span>
            </div>

            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </a>
        </form>
    </div>
</div>
<script>
    // Password
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const passwordIcon = togglePassword.querySelector('i');

    togglePassword.addEventListener('click', function () {
        if (password.type === 'password') {
            password.type = 'text';
            passwordIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            password.type = 'password';
            passwordIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    // Confirm Password
    const confirmPassword = document.getElementById('confirmPassword');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmIcon = toggleConfirmPassword.querySelector('i');

    toggleConfirmPassword.addEventListener('click', function () {
        if (confirmPassword.type === 'password') {
            confirmPassword.type = 'text';
            confirmIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            confirmPassword.type = 'password';
            confirmIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
