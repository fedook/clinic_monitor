<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – Clinic Visiting System</title>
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
        .reset-card {
            width: 420px;
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        .reset-header {
            background: linear-gradient(135deg, #1a2540, #0f6fcd);
            color: #fff;
            border-radius: 16px 16px 0 0;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
        }
        .reset-header h4 {
            font-weight: 700;
            margin-bottom: .5rem;
        }
        .reset-header p {
            opacity: .8;
            font-size: .9rem;
            margin: 0;
        }
        .reset-body {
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
<div class="card reset-card">
    <div class="reset-header">
        <i class="bi bi-shield-lock fs-1 mb-2 d-block"></i>
        <h4>Create New Password</h4>
        <p>Enter your new password below</p>
    </div>
    <div class="reset-body">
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

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="mb-3">
                <label class="form-label fw-semibold">New Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="••••••••" required minlength="8" autofocus>
                </div>
                <small class="text-muted">Minimum 8 characters</small>
                @error('password')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password_confirmation" class="form-control" 
                           placeholder="••••••••" required minlength="8">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-submit w-100 text-white">
                <i class="bi bi-check-lg me-2"></i>Reset Password
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
