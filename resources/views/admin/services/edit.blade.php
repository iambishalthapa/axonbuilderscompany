<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Service - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      transition: margin-left 0.3s ease;
    }

    .main-content {
      padding: 1px;
    }

    .sidebar-toggle-btn {
      display: none;
      margin-bottom: 15px;
    }

    @media (min-width: 820px) and (max-width: 1024px) {
      .sidebar-toggle-btn {
        display: inline-block;
      }
    }

    .page-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      margin-bottom: 20px;
      padding: 10px;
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

    .image-preview-panel {
      width: 172px;
      height: 173px;
      border-radius: 15px;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      margin-right: 30px;
    }

    .counter {
      font-size: 0.9rem;
      color: #6c757d;
      text-align: right;
    }

    .form-control.is-invalid {
      border-color: #dc3545;
    }

    .invalid-feedback {
      display: block;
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


    /* Responsive styles */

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
      <h1>Edit Service</h1>
      <p>Update the form below to modify the service details.</p>
    </div>

    @if(session('success'))
    <div id="successAlert" class="alert alert-success text-center">
      {{ session('success') }}
    </div>
    @endif
    
    @if(session('error'))
<div id="errorAlert" class="alert alert-danger text-center" role="alert">
  {{ session('error') }}
</div>
@endif

    <form action="{{ route('services.update', $service->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="form-section"
          novalidate>
      @csrf
      @method('PUT')

      <div class="row g-4">
        <div class="col-md-4 col-12 text-center">
          <div class="image-preview-panel"
               id="imagePreviewPanel"
               style="background-image: url('{{ asset('databaseimages/services/' . $service->services_image) }}');">
          </div>
        </div>

        <div class="col-md-8 col-12">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="services_image" class="form-label"><i class="bi bi-image me-1"></i>Service Image</label>
              <input type="file"
                     name="services_image"
                     id="services_image"
                     class="form-control @error('services_image') is-invalid @enderror"
                     accept="image/*"
                     onchange="previewImage(event)" />
              <small class="text-muted d-block mt-2">Recommended size: 600x400px</small>
              @error('services_image')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6 mb-3">
              <label for="service_title" class="form-label"><i class="bi bi-type me-1"></i>Service Title</label>
              <input type="text"
                     name="service_title"
                     id="service_title"
                     class="form-control @error('service_title') is-invalid @enderror"
                     value="{{ old('service_title', $service->services_title) }}"
                     required />
              @error('service_title')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="mb-3">
            <label for="short_description" class="form-label"><i class="bi bi-card-text me-1"></i>Short Description (max 50 chars)</label>
            <textarea name="short_description"
                      id="short_description"
                      class="form-control @error('short_description') is-invalid @enderror"
                      maxlength="50"
                      rows="2"
                      required>{{ old('short_description', $service->short_description) }}</textarea>
            <div class="counter"><span id="short_description_counter">0</span>/50</div>
            @error('short_description')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      <div class="form-group mt-4">
        <label for="written_description" class="form-label">Detailed Description (max 600 chars)</label>
        <textarea name="written_description"
                  id="written_description"
                  class="form-control @error('written_description') is-invalid @enderror"
                  maxlength="600"
                  rows="5"
                  required>{{ old('written_description', $service->written_description) }}</textarea>
        <div class="counter"><span id="written_description_counter">0</span>/600</div>
        @error('written_description')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group text-center mt-4">
        <button type="submit" class="btn btn-custom">Update Service</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function previewImage(event) {
      const input = event.target;
      const panel = document.getElementById('imagePreviewPanel');
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
          panel.style.backgroundImage = `url('${e.target.result}')`;
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    function updateCounter(fieldId, maxLength) {
      const text = document.getElementById(fieldId).value;
      document.getElementById(fieldId + '_counter').innerText = text.length;
    }

   document.addEventListener('DOMContentLoaded', () => {
  // Initial update
  updateCounter('short_description', 50);
  updateCounter('written_description', 600);

  // 🔧 Attach input event listeners to update counter on typing
  document.getElementById('short_description').addEventListener('input', () => {
    updateCounter('short_description', 50);
  });

  document.getElementById('written_description').addEventListener('input', () => {
    updateCounter('written_description', 600);
  });

  // Success alert fade out
  const successAlert = document.getElementById('successAlert');
  if (successAlert) {
    setTimeout(() => {
      successAlert.style.transition = 'opacity 1s ease';
      successAlert.style.opacity = '0';
      setTimeout(() => successAlert.remove(), 1000);
    }, 5000);
  }

  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  sidebarToggleBtn?.addEventListener('click', () => {
    document.body.classList.toggle('sidebar-collapsed');
  });
});

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Update counters initially
    updateCounter('short_description', 50);
    updateCounter('written_description', 600);

    // Attach input event listeners to update character counters
    document.getElementById('short_description').addEventListener('input', () => {
      updateCounter('short_description', 50);
    });
    document.getElementById('written_description').addEventListener('input', () => {
      updateCounter('written_description', 600);
    });

    // Fade out success alert
    const successAlert = document.getElementById('successAlert');
    if (successAlert) {
      setTimeout(() => {
        successAlert.style.transition = 'opacity 1s ease';
        successAlert.style.opacity = '0';
        setTimeout(() => successAlert.remove(), 1000);
      }, 5000);
    }
    
    // Fade out error alert
    const errorAlert = document.getElementById('errorAlert');
    if (errorAlert) {
      setTimeout(() => {
        errorAlert.style.transition = 'opacity 1s ease';
        errorAlert.style.opacity = '0';
        setTimeout(() => errorAlert.remove(), 1000);
      }, 5000);
    }

    // Store initial form values (including image filename from Laravel)
    const initialFormData = {
      service_title: document.getElementById('service_title').value.trim(),
      short_description: document.getElementById('short_description').value.trim(),
      written_description: document.getElementById('written_description').value.trim(),
      services_image: "{{ $service->services_image }}"
    };

    const form = document.querySelector('form');

    form.addEventListener('submit', function (e) {
      const currentFormData = {
        service_title: document.getElementById('service_title').value.trim(),
        short_description: document.getElementById('short_description').value.trim(),
        written_description: document.getElementById('written_description').value.trim(),
        services_image: document.getElementById('services_image').files[0]?.name || "{{ $service->services_image }}"
      };

      const hasChanged = Object.keys(initialFormData).some(key => {
        return initialFormData[key] !== currentFormData[key];
      });

      if (!hasChanged) {
        e.preventDefault();
        alert('No changes detected. Update is already done.');
      }
    });
  });
</script>

  </script>
</body>
</html>
