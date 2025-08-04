<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Verify Code - Admin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #0077ab, #11abe3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .verify-card {
            max-width: 420px;
            width: 100%;
            padding: 30px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            font-weight: 500;
        }

        .btn-link {
            font-size: 0.9rem;
            padding: 0;
            text-decoration: underline;
        }

        .btn-disabled {
            pointer-events: none;
            opacity: 0.6;
        }
    </style>
</head>
<body>

<div class="verify-card">
    <h4 class="text-center mb-3">Verification Code</h4>

    {{-- Success Message --}}
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Verify Code Form --}}
    <form action="{{ route('admin.verify-code.verify') }}" method="POST" class="mb-3">
        @csrf
        <div class="mb-3">
            <label for="verification_code" class="form-label">Enter 6-digit Code</label>
            <input
                type="text"
                name="verification_code"
                id="verification_code"
                class="form-control @error('verification_code') is-invalid @enderror"
                maxlength="6"
                required
                autofocus
                autocomplete="off"
                pattern="\d{6}"
                title="Enter exactly 6 digits"
            />
            @error('verification_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid mb-2">
            <button type="submit" class="btn btn-primary">Verify</button>
        </div>
    </form>

    <div class="text-center mt-3">
        <form method="POST" action="{{ route('admin.verify-code.resend') }}" id="resendForm">
            @csrf
            <button type="submit" id="resendBtn" class="btn btn-link text-decoration-none p-0" style="display: none;">Resend Code</button>
        </form>
        <div id="timer">Resend available in <span id="seconds">60</span>s</div>
    </div>
</div>

<script>
    let countdown = 60;
    const timerElement = document.getElementById('seconds');
    const timerText = document.getElementById('timer');
    const resendBtn = document.getElementById('resendBtn');
    const resendForm = document.getElementById('resendForm');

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

    // When the user clicks Resend, restart timer after submit
    resendForm.addEventListener('submit', function () {
        startTimer();
    });
</script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
