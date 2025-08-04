<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Career - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    .main-content {
        padding: 1rem;
    }
    


    .page-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      margin-bottom: 20px;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .page-header h1 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
    }

    .form-section {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    .form-label {
      font-weight: 600;
      color: #333;
    }

    .btn-custom {
      background-color: #0077ab;
      color: #fff;
      border-radius: 50px;
      padding: 12px 50px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
    }

    .top-inputs-row {
      display: flex;
      gap: 20px;
      margin-bottom: 1rem;
      flex-wrap: wrap;
    }

    .top-inputs-row > .form-group {
      flex: 1 1 45%;
      min-width: 250px;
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
      color: #dc3545;
    }

     /* Screens between 1025px and 1299px */
    @media (min-width: 1025px) and (max-width: 1299px) {
      .main-content {
        margin-left: 250px;
        padding: 1rem 10rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }

      .table-responsive {
        min-height: 463px;
        height: 450px;
      }
    }

    /* Screens 1300px and above */
    @media (min-width: 1300px) {
      .main-content {
        margin-left: 173px;
        padding: 1rem 10rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }

      .table-responsive {
        min-height: 463px;
        height: 450px;
      }
    }

    /* Below 991px */
    @media (max-width: 991px) {
      .main-content {
        margin-left: 0;
        padding: 20px;
      }

      .image-preview-panel {
        margin: 0 auto 1rem auto;
        width: 100%;
        height: 200px;
        border-radius: 10px;
      }
    }

    /* Below 768px - mobile focused */
    @media (max-width: 767.98px) {
      .main-content {
        padding: 15px;
      }

      .form-section {
        padding: 25px;
      }

      .page-header h1 {
        font-size: 1.75rem;
      }

      .btn-custom {
        width: 100%;
        padding: 12px;
        font-size: 1rem;
      }
    }


  </style>
</head>
<body>

  @include('admin.admin_navigation')

  <div class="main-content">
    <div class="page-header">
      <h1>Edit Career</h1>
      <p>Update the details of the selected career opportunity.</p>
    </div>

    @if(session('success'))
      <div class="alert alert-success text-center" id="successMessage">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('career.update', $career->id) }}" method="POST" class="form-section">
      @csrf
      @method('PUT')

      <div class="top-inputs-row">
        <div class="form-group">
          <label for="title" class="form-label"><i class="bi bi-type me-1"></i>Title</label>
          <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                 value="{{ old('title', $career->title) }}" required>
          @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="type" class="form-label"><i class="bi bi-briefcase me-1"></i>Type</label>
          <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
            <option value="full-time" {{ old('type', $career->type) == 'full-time' ? 'selected' : '' }}>Full-Time</option>
            <option value="part-time" {{ old('type', $career->type) == 'part-time' ? 'selected' : '' }}>Part-Time</option>
            <option value="intern" {{ old('type', $career->type) == 'intern' ? 'selected' : '' }}>Intern</option>
          </select>
          @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="top-inputs-row">
        <div class="form-group">
          <label for="location" class="form-label"><i class="bi bi-geo-alt me-1"></i>Location</label>
          <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror"
                 value="{{ old('location', $career->location) }}" required>
          @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="expiry_date" class="form-label"><i class="bi bi-calendar3 me-1"></i>Expiry Date</label>
          <input type="date" name="expiry_date" id="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror"
                 value="{{ old('expiry_date', \Illuminate\Support\Carbon::parse($career->expiry_date)->format('Y-m-d')) }}" required>
          @error('expiry_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="form-group mt-3">
        <label for="minimum_qualifications" class="form-label"><i class="bi bi-mortarboard me-1"></i>Minimum Qualifications (Max 300)</label>
        <textarea name="minimum_qualifications" id="minimum_qualifications"
                  class="form-control @error('minimum_qualifications') is-invalid @enderror"
                  rows="3" maxlength="300"
                  oninput="updateCounter('minimum_qualifications', 300)"
                  required>{{ old('minimum_qualifications', $career->minimum_qualifications) }}</textarea>
        <div class="counter"><span id="minimum_qualifications_counter">0</span>/300</div>
        @error('minimum_qualifications') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="form-group mt-3">
        <label for="description" class="form-label"><i class="bi bi-card-text me-1"></i>Job Description (Max 600)</label>
        <textarea name="description" id="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="4" maxlength="600"
                  oninput="updateCounter('description', 600)"
                  required>{{ old('description', $career->description) }}</textarea>
        <div class="counter"><span id="description_counter">0</span>/600</div>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="form-group mt-3">
        <label for="responsibilities" class="form-label"><i class="bi bi-list-check me-1"></i>Responsibilities (Max 600)</label>
        <textarea name="responsibilities" id="responsibilities"
                  class="form-control @error('responsibilities') is-invalid @enderror"
                  rows="4" maxlength="600"
                  oninput="updateCounter('responsibilities', 600)"
                  required>{{ old('responsibilities', $career->responsibilities) }}</textarea>
        <div class="counter"><span id="responsibilities_counter">0</span>/600</div>
        @error('responsibilities') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="form-group mt-3">
        <label for="others" class="form-label"><i class="bi bi-info-circle me-1"></i>Other (Optional)</label>
        <textarea name="others" id="others"
                  class="form-control @error('others') is-invalid @enderror"
                  rows="3">{{ old('others', $career->others ?? '') }}</textarea>
        @error('others') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="form-group text-center mt-4">
        <button type="submit" class="btn btn-custom">Update Career</button>
      </div>

    </form>
  </div>

  <script>
     function updateCounter(fieldId, maxLength) {
    const textarea = document.getElementById(fieldId);
    const counter = document.getElementById(fieldId + '_counter');
    if (textarea && counter) {
      counter.textContent = textarea.value.length;
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    updateCounter('minimum_qualifications', 300);
    updateCounter('description', 600);
    updateCounter('responsibilities', 600);

    const successMessage = document.getElementById('successMessage');
    const errorMessage = document.getElementById('errorMessage');
   

    [successMessage, errorMessage].forEach(el => {
      if (el) {
        setTimeout(() => {
          el.remove();
        }, 5000);
      }
    });
  });

  </script>

</body>
</html>
