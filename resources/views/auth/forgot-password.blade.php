<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password – Clinic Visiting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a2540 0%, #0f6fcd 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .forgot-card {
            width: 420px;
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        .forgot-header {
            background: linear-gradient(135deg, #1a2540, #0f6fcd);
            color: #fff;
            border-radius: 16px 16px 0 0;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
        }
        .forgot-header h4 {
            font-weight: 700;
            margin-bottom: .5rem;
        }
        .forgot-header p {
            opacity: .8;
            font-size: .9rem;
            margin: 0;
        }
        .forgot-body {
            padding: 2rem;
        }
        .btn-submit {
            background: #0f6fcd;
            border: none;
            padding: .75rem;
            font-weight: 600;
        }
        .btn-submit:hover {
            background: #0a5aab;
        }
    </style>
</head>
<body>
<div class="card forgot-card">
    <div class="forgot-header">
        <i class="bi bi-key fs-1 mb-2 d-block"></i>
        <h4>Forgot Password?</h4>
        <p>Don't worry, we'll help you recover it</p>
    </div>
    <div class="forgot-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('password.send-reset') }}" method="POST">
            @csrf
            
            <p class="text-muted small mb-3">
                Enter your email address and we'll send you a link to reset your password.
            </p>

            <div class="mb-4">
                <label class="form-label fw-semibold">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
                </div>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-submit w-100 text-white mb-3">
                <i class="bi bi-arrow-right me-2"></i>Send Reset Link
            </button>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-decoration-none text-primary small">
                    <i class="bi bi-arrow-left me-1"></i>Back to Login
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
