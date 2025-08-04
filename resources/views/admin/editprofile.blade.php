<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Profile - Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    /* Global box-sizing so padding doesn't cause overflow */
    *, *::before, *::after {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
      color: #333;
    }
    .main-content {
      width: 100%;
      max-width: 700px;
      padding: 2rem 2.5rem;
      margin: 0 auto; /* center horizontally */
    }
    .alert-error {
  background-color: #f8d7da;
  border-radius: 12px;
  padding: 1rem 1.5rem;
  font-weight: 600;
  color: #842029;
  text-align: center;
  max-width: 600px;
  margin: 0 auto 2rem;
  box-shadow: 0 4px 12px rgba(168, 37, 51, 0.2);
  user-select: none;
  outline: none;
}

    .page-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      margin-bottom: 25px;
      padding: 25px;
      border-radius: 16px;
      text-align: center;
      user-select: none;
    }
    .page-header h1 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
    }
    .page-header p {
      font-size: 1rem;
      margin: 0;
      font-weight: 500;
    }
    label.form-label {
      font-weight: 600;
      color: #333;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 1rem;
    }
    input.form-control,
    textarea.form-control {
      border-radius: 16px;
      border: 1.8px solid #ced4da;
      padding: 0.85rem 1.1rem;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
      background-color: #f9fafb;
      color: #333;
      box-shadow: none;
      width: 100%;
      max-width: 100%;
      /* Prevent inputs from breaking layout */
      word-break: break-word;
      overflow-wrap: break-word;
    }
    input.form-control:focus,
    textarea.form-control:focus {
      outline: none;
      border-color: #0077ab;
      box-shadow: 0 0 10px rgba(0, 119, 171, 0.3);
      background-color: #fff;
    }
    .is-invalid {
      border-color: #dc3545 !important;
      background-color: #fef2f2 !important;
    }
    .invalid-feedback {
      color: #dc3545;
      font-size: 0.875rem;
      margin-top: 0.25rem;
      display: block;
    }
    .btn-primary-custom {
      background-color: #0077ab;
      color: #fff;
      border-radius: 50px;
      padding: 14px 50px;
      font-weight: 600;
      font-size: 1.1rem;
      border: none;
      cursor: pointer;
      display: block;
      margin: 2rem auto 0;
      max-width: 300px;
      transition: background 0.3s ease, transform 0.2s ease;
      user-select: none;
      width: 100%;
      text-align: center;
    }
    .btn-primary-custom:hover {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      transform: translateY(-2px);
    }
    .btn-toggle {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      width: 100%;
      max-width: 300px;
      margin: 1.5rem auto;
      padding: 12px 0;
      font-weight: 600;
      font-size: 1rem;
      border-radius: 50px;
      border: 2px solid #0077ab;
      color: #0077ab;
      background: transparent;
      cursor: pointer;
      user-select: none;
      transition: all 0.3s ease;
      text-align: center;
    }
    .btn-toggle:hover {
      background: #0077ab;
      color: white;
      box-shadow: 0 4px 15px rgba(17, 171, 227, 0.5);
    }
    .alert-success {
      background-color: #d1f0fd;
      border-radius: 12px;
      padding: 1rem 1.5rem;
      font-weight: 600;
      color: #05668d;
      text-align: center;
      max-width: 600px;
      margin: 0 auto 2rem;
      box-shadow: 0 4px 12px rgba(5, 102, 141, 0.2);
    }
    #emailChangeFields, #passwordChangeFields {
      display: none;
      margin-top: 1.25rem;
      padding-top: 1rem;
      border-top: 1px solid #e0e0e0;
    }
    @media (max-width: 575.98px) {
      .main-content {
        margin: 1.5rem 1rem 3rem;
        padding: 1.5rem 1.5rem;
      }
      .btn-primary-custom,
      .btn-toggle {
        max-width: 100%;
        font-size: 1rem;
        padding: 12px 0;
      }
    }
  </style>
</head>
<body>

  @include('admin.admin_navigation')

  <div class="container main-content">
    <div class="page-header">
      <h1>Edit Profile</h1>
      <p>Update your profile information below.</p>
    </div>

    @if(session('status'))
      <div class="alert-success" role="alert">
        {{ session('status') }}
      </div>
    @endif
    
    @if($errors->any())
  <div id="errorAlert" class="alert-error" role="alert" tabindex="0">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

    <form method="POST" action="{{ route('admin.updateprofile') }}" novalidate>
      @csrf

      <div class="mb-4">
        <label for="name" class="form-label">
          <i class="bi bi-person-fill"></i> Name <span style="color:#dc3545">*</span>
        </label>
        <input
          id="name"
          name="name"
          type="text"
          class="form-control @error('name') is-invalid @enderror"
          value="{{ old('name', $user->name) }}"
          required
          autocomplete="name"
          autofocus
        />
        @error('name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-4">
        <label for="email" class="form-label">
          <i class="bi bi-envelope-fill"></i> Email <span style="color:#dc3545">*</span>
        </label>
        <input
          id="email"
          name="email"
          type="email"
          class="form-control"
          value="{{ old('email', $user->email) }}"
          readonly
        />
      </div>

      <button type="button" id="toggleEmailBtn" class="btn-toggle">
        <i class="bi bi-envelope"></i> Change Email
      </button>

      <section id="emailChangeFields" aria-hidden="true">
        <div class="mb-4">
          <label for="new_email" class="form-label">
            <i class="bi bi-envelope"></i> New Email <span style="color:#dc3545">*</span>
          </label>
          <input
            id="new_email"
            name="email"
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email) }}"
            autocomplete="email"
          />
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label for="current_password_for_email" class="form-label">
            <i class="bi bi-lock-fill"></i> Current Password <span style="color:#dc3545">*</span> (required to change email)
          </label>
          <input
            id="current_password_for_email"
            name="current_password_for_email"
            type="password"
            class="form-control @error('current_password_for_email') is-invalid @enderror"
            autocomplete="current-password"
            placeholder="Enter your current password"
          />
          @error('current_password_for_email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </section>

      <button type="button" id="togglePasswordBtn" class="btn-toggle">
        <i class="bi bi-key"></i> Change Password
      </button>

      <section id="passwordChangeFields" aria-hidden="true">
        <div class="mb-4">
          <label for="new_password" class="form-label">
            <i class="bi bi-key-fill"></i> New Password
          </label>
          <input
            id="new_password"
            name="new_password"
            type="password"
            class="form-control @error('new_password') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="Enter new password"
          />
          @error('new_password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label for="new_password_confirmation" class="form-label">
            <i class="bi bi-key-fill"></i> Confirm New Password
          </label>
          <input
            id="new_password_confirmation"
            name="new_password_confirmation"
            type="password"
            class="form-control"
            autocomplete="new-password"
            placeholder="Confirm new password"
          />
        </div>
      </section>

      <button type="submit" class="btn-primary-custom" aria-label="Update Profile">Update Profile</button>
    </form>
  </div>

  <script>
    const toggleEmailBtn = document.getElementById('toggleEmailBtn');
    const emailFields = document.getElementById('emailChangeFields');

    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordFields = document.getElementById('passwordChangeFields');

    toggleEmailBtn.addEventListener('click', () => {
      if (emailFields.style.display === 'block') {
        emailFields.style.display = 'none';
        emailFields.setAttribute('aria-hidden', 'true');
        toggleEmailBtn.innerHTML = '<i class="bi bi-envelope"></i> Change Email';
        document.getElementById('new_email').value = '{{ $user->email }}';
        document.getElementById('current_password_for_email').value = '';
      } else {
        emailFields.style.display = 'block';
        emailFields.setAttribute('aria-hidden', 'false');
        toggleEmailBtn.innerHTML = '<i class="bi bi-x-circle"></i> Cancel Email Change';
        document.getElementById('new_email').focus();
      }
    });

    togglePasswordBtn.addEventListener('click', () => {
      if (passwordFields.style.display === 'block') {
        passwordFields.style.display = 'none';
        passwordFields.setAttribute('aria-hidden', 'true');
        togglePasswordBtn.innerHTML = '<i class="bi bi-key"></i> Change Password';
        document.getElementById('new_password').value = '';
        document.getElementById('new_password_confirmation').value = '';
      } else {
        passwordFields.style.display = 'block';
        passwordFields.setAttribute('aria-hidden', 'false');
        togglePasswordBtn.innerHTML = '<i class="bi bi-x-circle"></i> Cancel Password Change';
        document.getElementById('new_password').focus();
      }
    });

    // Show fields if validation errors are present
    @if($errors->has('email') || $errors->has('current_password_for_email'))
      emailFields.style.display = 'block';
      emailFields.setAttribute('aria-hidden', 'false');
      toggleEmailBtn.innerHTML = '<i class="bi bi-x-circle"></i> Cancel Email Change';
    @endif

    @if($errors->has('new_password') || $errors->has('new_password_confirmation'))
      passwordFields.style.display = 'block';
      passwordFields.setAttribute('aria-hidden', 'false');
      togglePasswordBtn.innerHTML = '<i class="bi bi-x-circle"></i> Cancel Password Change';
    @endif
    
    
    function autoDismissAlert(id, timeout = 5000) {
  const alert = document.getElementById(id);
  if (alert) {
    // Set focus for accessibility so screen readers announce it
    alert.focus();
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => {
        alert.remove();
      }, 500);
    }, timeout);
  }
}

autoDismissAlert('successAlert', 5000);
autoDismissAlert('errorAlert', 7000); // error alert stays a bit longer

  </script>
</body>
</html>
