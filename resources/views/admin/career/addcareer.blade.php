<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Career - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
    }

    .career-content {
      padding: 1rem;
    }

    .career-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      margin-bottom: 15px;
      padding: 20px;
      border-radius: 16px;
      text-align: center;
    }

    .career-header h1 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
    }

    .career-form-container {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    .career-label {
      font-weight: 600;
      color: #333;
    }

    .btn-career-submit {
      background-color: #0077ab;
      color: #fff;
      border-radius: 50px;
      padding: 12px 50px;
      font-size: 1rem;
      border: none;
    }

    .btn-career-submit:hover {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      transform: translateY(-1px);
    }

    .counter {
      font-size: 0.9rem;
      color: #6c757d;
      text-align: right;
      margin-top: 0.25rem;
    }

    .form-control.is-invalid {
      border-color: #dc3545;
    }

    .invalid-feedback {
      display: block;
      font-size: 0.875em;
      color: #dc3545;
    }

    #careerSuccessAlert {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1055;
      min-width: 300px;
      max-width: 90vw;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    @media (min-width: 1025px) and (max-width: 1299px) {
      .career-content {
        margin-left: 250px;
        padding: 1rem 8rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }
    }

    @media (min-width: 1300px) {
      .career-content {
        margin-left: 173px;
        padding: 1rem 10rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }
    }

    @media (max-width: 991px) {
      .career-image-preview {
        height: 200px;
        margin-bottom: 1rem;
      }
    }

    @media (max-width: 767.98px) {
      .career-image-preview {
        width: 90%;
        height: 180px;
        margin: 0 auto 1rem auto;
        border-radius: 10px;
      }

      .career-content {
        padding: 1rem;
      }

      .career-form-container {
        padding: 1.5rem;
      }

      .career-header h1 {
        font-size: 1.75rem;
      }

      .career-header p {
        font-size: 0.95rem;
      }

      .btn-career-submit {
        width: 100%;
        padding: 12px;
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="career-content">
  <div class="career-header">
    <h1>Add New Career</h1>
    <p class="text-white">Fill the form to post a new career opportunity.</p>
  </div>

  @if(session('success'))
    <div class="alert alert-success text-center auto-dismiss" role="alert">
      {{ session('success') }}
    </div>
  @endif
  
  @if(session('error'))
  <div class="alert alert-danger text-center auto-dismiss" role="alert">
    {{ session('error') }}
  </div>
@endif


  <form action="{{ route('career.store') }}" method="POST" class="career-form-container" novalidate>
    @csrf

    <div class="row">
      <div class="form-group col-md-6 mb-3">
        <label for="title" class="career-label"><i class="bi bi-type me-1"></i>Title</label>
        <input
          type="text"
          name="title"
          id="title"
          class="form-control @error('title') is-invalid @enderror"
          value="{{ old('title') }}"
          placeholder="Enter career title"
          required
          oninput="clearError('title')"
        />
        @error('title')
          <div class="invalid-feedback" id="title_error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group col-md-6 mb-3">
        <label for="type" class="career-label"><i class="bi bi-briefcase me-1"></i>Type</label>
        <select
          name="type"
          id="type"
          class="form-select @error('type') is-invalid @enderror"
          required
          onchange="clearError('type')"
        >
          <option value="" disabled {{ old('type') ? '' : 'selected' }}>-- Select Type --</option>
          <option value="full-time" {{ old('type') == 'full-time' ? 'selected' : '' }}>Full-Time</option>
          <option value="part-time" {{ old('type') == 'part-time' ? 'selected' : '' }}>Part-Time</option>
          <option value="intern" {{ old('type') == 'intern' ? 'selected' : '' }}>Intern</option>
        </select>
        @error('type')
          <div class="invalid-feedback" id="type_error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="row">
      <div class="form-group col-md-6 mb-3">
        <label for="location" class="career-label"><i class="bi bi-geo-alt me-1"></i>Location</label>
        <input
          type="text"
          name="location"
          id="location"
          class="form-control @error('location') is-invalid @enderror"
          value="{{ old('location') }}"
          required
          placeholder="Enter job location"
          oninput="clearError('location')"
        />
        @error('location')
          <div class="invalid-feedback" id="location_error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group col-md-6 mb-3">
        <label for="expiry_date" class="career-label"><i class="bi bi-calendar3 me-1"></i> Expiry Date</label>
        <input
          type="date"
          name="expiry_date"
          id="expiry_date"
          class="form-control @error('expiry_date') is-invalid @enderror"
          value="{{ old('expiry_date') }}"
          required
          onchange="clearError('expiry_date')"
        />
        @error('expiry_date')
          <div class="invalid-feedback" id="expiry_date_error">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="form-group mt-4">
      <label for="minimum_qualifications" class="career-label"><i class="bi bi-mortarboard me-1"></i> Minimum Qualifications (Max 300)</label>
      <textarea
        name="minimum_qualifications"
        id="minimum_qualifications"
        class="form-control @error('minimum_qualifications') is-invalid @enderror"
        maxlength="300"
        required
        placeholder="Enter qualifications"
        rows="3"
        oninput="updateCounter('minimum_qualifications', 300); clearError('minimum_qualifications')"
      >{{ old('minimum_qualifications') }}</textarea>
      <div class="counter"><span id="minimum_qualifications_counter">0</span>/300</div>
      @error('minimum_qualifications')
        <div class="invalid-feedback" id="minimum_qualifications_error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form-group mt-4">
      <label for="description" class="career-label"><i class="bi bi-card-text me-1"></i> Job Description (Max 600)</label>
      <textarea
        name="description"
        id="description"
        class="form-control @error('description') is-invalid @enderror"
        maxlength="600"
        required
        rows="4"
        placeholder="Enter job description"
        oninput="updateCounter('description', 600); clearError('description')"
      >{{ old('description') }}</textarea>
      <div class="counter"><span id="description_counter">0</span>/600</div>
      @error('description')
        <div class="invalid-feedback" id="description_error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form-group mt-4">
      <label for="responsibilities" class="career-label"><i class="bi bi-list-check me-1"></i>Responsibilities (Max 600)</label>
      <textarea
        name="responsibilities"
        id="responsibilities"
        class="form-control @error('responsibilities') is-invalid @enderror"
        maxlength="600"
        required
        rows="4"
        placeholder="Enter responsibilities"
        oninput="updateCounter('responsibilities', 600); clearError('responsibilities')"
      >{{ old('responsibilities') }}</textarea>
      <div class="counter"><span id="responsibilities_counter">0</span>/600</div>
      @error('responsibilities')
        <div class="invalid-feedback" id="responsibilities_error">{{ $message }}</div>
      @enderror
    </div>

    <div class="form-group mt-4">
      <label for="others" class="career-label"><i class="bi bi-info-circle me-1"></i>Other (Optional)</label>
      <input
        type="text"
        name="others"
        id="others"
        class="form-control @error('others') is-invalid @enderror"
        value="{{ old('others') }}"
        placeholder="Enter additional information"
        oninput="clearError('others')"
      />
      @error('others')
        <div class="invalid-feedback" id="others_error">{{ $message }}</div>
      @enderror
    </div>

    <div class="text-center mt-4">
      <button type="submit" class="btn btn-career-submit">Add Career</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    updateCounter('minimum_qualifications', 300);
    updateCounter('description', 600);
    updateCounter('responsibilities', 600);
  });

  function updateCounter(fieldId, maxLength) {
    const textarea = document.getElementById(fieldId);
    const counter = document.getElementById(fieldId + '_counter');
    if (textarea && counter) {
      counter.textContent = textarea.value.length;
    }
  }

  function clearError(fieldId) {
    const input = document.getElementById(fieldId);
    const errorDiv = document.getElementById(fieldId + '_error');
    if (input.classList.contains('is-invalid')) {
      input.classList.remove('is-invalid');
    }
    if (errorDiv) {
      errorDiv.style.display = 'none';
    }
  }

  setTimeout(() => {
    const alert = document.querySelector('.auto-dismiss');
    if (alert) {
      alert.style.display = 'none';
    }
  }, 5000);
</script>

</body>
</html>
