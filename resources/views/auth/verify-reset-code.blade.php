<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Reset Code - YourApp</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #11abe3, #0077ab);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            max-width: 420px;
            width: 100%;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            background-color: #fff;
        }

        .form-label {
            font-weight: 500;
        }

        .info-text {
            font-size: 0.9rem;
            color: #555;
        }

        .disabled-btn {
            pointer-events: none;
            opacity: 0.5;
        }

        #timer {
            font-size: 0.9rem;
            color: #777;
        }
    </style>
</head>
<body>

<div class="card">
    <h4 class="text-center mb-3">Verify Code</h4>
    <p class="text-center info-text mb-4">We’ve sent a 6-digit verification code to <strong>{{ $email }}</strong>. Please enter it below.</p>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.verifyCode') }}">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="mb-3">
            <label for="code" class="form-label">Verification Code</label>
            <input 
                type="text" 
                id="code" 
                name="code" 
                class="form-control @error('code') is-invalid @enderror" 
                required 
                autofocus
            >
            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary" style="background-color: #0077ab;">Verify Code</button>
        </div>
    </form>

    <div class="text-center mt-3">
        <form method="POST" action="{{ route('password.resend') }}" id="resendForm">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <button type="submit" id="resendBtn" class="btn btn-link text-decoration-none p-0" style="display: none;">Resend Code</button>
        </form>
        <div id="timer">Resend available in <span id="seconds">60</span>s</div>
    </div>

    <!-- ✅ Added Go Back to Login button -->
    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">← Go Back to Login</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let countdown = 60;
    let timerElement = document.getElementById('seconds');
    let timerText = document.getElementById('timer');
    let resendBtn = document.getElementById('resendBtn');

    const startTimer = () => {
        resendBtn.style.display = 'none';
        timerText.style.display = 'block';
        countdown = 60;
        timerElement.textContent = countdown;

        let interval = setInterval(() => {
            countdown--;
            timerElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(interval);
                timerText.style.display = 'none';
                resendBtn.style.display = 'inline-block';
            }
        }, 1000);
    };

    // Start initial 60s timer on load
    startTimer();

    // When the user clicks the Resend button, restart the timer after submit
    document.getElementById('resendForm').addEventListener('submit', function () {
        startTimer();
    });
</script>

</body>
</html>
