<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Create Service - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
    }

    .main-content {
      padding: 1rem;
    }

    .page-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      margin-bottom: 15px;
      padding: 20px;
      border-radius: 16px;
      text-align: center;
    }

    .page-header h1 {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
    }

    .form-section {
      background: #fff;
      padding: 30px;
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
      border: none;
    }

    .btn-custom:hover {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      transform: translateY(-1px);
    }

    .image-preview-panel {
      width: 100%;
      max-width: 172px;
      height: 173px;
      border-radius: 15px;
      background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRqItMEHRi0-glvCU-WK_IttS5ehFZCG5qrQ&s');
      background-size: cover;
      background-position: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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

   #successAlert,
#errorAlert {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 1055;
  min-width: 300px;
  max-width: 90vw;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  transition: opacity 0.5s ease;
}

    
        /* For screens between 1025px and 1299px */
    @media (min-width: 1025px) and (max-width: 1299px) {
      .main-content {
        margin-left: 250px;
        padding: 1rem 8rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }

    
    }

    /* For screens 1300px and above */
    @media (min-width: 1300px) {
      .main-content {
        margin-left: 173px;
        padding: 1rem 10rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }
    }

    @media (max-width: 991px) {
      .image-preview-panel {
        height: 200px;
        margin-bottom: 1rem;
      }
    }
    @media (max-width: 767.98px) {
  .image-preview-panel {
    width: 90%;
    height: 180px;
    margin: 0 auto 1rem auto;
    border-radius: 10px;
  }

  .main-content {
    padding: 1rem;
  }

  .form-section {
    padding: 1.5rem;
  }

  .page-header h1 {
    font-size: 1.75rem;
  }

  .page-header p {
    font-size: 0.95rem;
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

  <div class="container main-content">
    <div class="page-header">
      <h1>Create New Service</h1>
      <p>Complete the form below to add a service to your website.</p>
    </div>

    @if(session('success'))
    <div id="successAlert" class="alert alert-success text-center" role="alert">
      {{ session('success') }}
    </div>
    @endif
    
    @if(session('error'))
<div id="errorAlert" class="alert alert-danger text-center" role="alert">
  {{ session('error') }}
</div>
@endif


    <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data" class="form-section" novalidate>
      @csrf

      <div class="row g-4">
        <!-- Image Preview -->
        <div class="col-12 col-md-4 d-flex justify-content-center">
          <div class="image-preview-panel" id="imagePreviewPanel"></div>
        </div>

        <!-- Input Fields -->
        <div class="col-12 col-md-8">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label for="services_image" class="form-label"><i class="bi bi-image me-1"></i>Service Image</label>
              <input
                type="file"
                name="services_image"
                id="services_image"
                class="form-control @error('services_image') is-invalid @enderror"
                accept="image/*"
                onchange="previewImage(event)"
                required
              />
              <small class="text-muted">Recommended size: 600x400px</small>
              @error('services_image')
              <div class="invalid-feedback" id="services_image_error">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label for="service_title" class="form-label"><i class="bi bi-type me-1"></i>Service Title <small>(Alphabets Only)</small></label>
              <input
                type="text"
                name="service_title"
                id="service_title"
                class="form-control @error('service_title') is-invalid @enderror"
                placeholder="Enter service title"
                required
              />
              @error('service_title')
              <div class="invalid-feedback" id="service_title_error">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <label for="short_description" class="form-label"> <i class="bi bi-card-text me-1"></i>Service Description <small>(Max 50 characters)</small></label>
              <textarea
                name="short_description"
                id="short_description"
                rows="2"
                maxlength="50"
                class="form-control @error('short_description') is-invalid @enderror"
                required
              >{{ old('short_description') }}</textarea>
              <div class="counter"><span id="short_description_counter">0</span>/50</div>
              @error('short_description')
              <div class="invalid-feedback" id="short_description_error">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Full-width text area -->
      <div class="row mt-4">
        <div class="col-12">
          <label for="written_description" class="form-label"> <i class="bi bi-journal-text me-1"></i>Detailed Description <small>(Max 600 characters)</small></label>
          <textarea
            name="written_description"
            id="written_description"
            rows="5"
            maxlength="600"
            class="form-control @error('written_description') is-invalid @enderror"
            required
          >{{ old('written_description') }}</textarea>
          <div class="counter"><span id="written_description_counter">0</span>/600</div>
          @error('written_description')
          <div class="invalid-feedback" id="written_description_error">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="text-center mt-4">
        <button type="submit" class="btn btn-custom">Add Service</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function previewImage(event) {
      const panel = document.getElementById('imagePreviewPanel');
      const reader = new FileReader();
      reader.onload = e => panel.style.backgroundImage = `url('${e.target.result}')`;
      if (event.target.files[0]) reader.readAsDataURL(event.target.files[0]);
    }

    function updateCounter(fieldId) {
      const el = document.getElementById(fieldId);
      const counter = document.getElementById(fieldId + '_counter');
      if (el && counter) {
        counter.textContent = el.value.length;
      }
    }

    function clearError(fieldId) {
      const el = document.getElementById(fieldId);
      const errorEl = document.getElementById(fieldId + '_error');
      if (el) el.classList.remove('is-invalid');
      if (errorEl) errorEl.style.display = 'none';
    }

    ['service_title', 'short_description', 'written_description'].forEach(id => {
      const el = document.getElementById(id);
      if (el) {
        el.addEventListener('input', () => {
          updateCounter(id);
          clearError(id);
        });
        el.addEventListener('focus', () => clearError(id));
      }
    });

    document.getElementById('services_image')?.addEventListener('change', () => {
      clearError('services_image');
    });

  window.onload = () => {
    ['successAlert', 'errorAlert'].forEach(id => {
      const alert = document.getElementById(id);
      if (alert) {
        setTimeout(() => {
          alert.style.opacity = '0';
          setTimeout(() => alert.remove(), 1000);
        }, 3000);
      }
    });

    updateCounter('short_description');
    updateCounter('written_description');
  };
  </script>
</body>
</html>
