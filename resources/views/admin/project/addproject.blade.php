<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Create Project - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    *, *::before, *::after {
      box-sizing: border-box;
    }

    html, body {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    body {
      background-color: #f8f9fc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .project-content {
      padding: 1px;
    }

    .project-header {
      background: linear-gradient(135deg, #0e76a8, #00b4d8);
      color: white !important;
      margin-bottom: 20px;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .project-form-container {
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    .project-label {
      font-weight: 600;
      color: #333;
      margin-bottom: 0.5rem;
      display: block;
    }

    .btn-project-submit {
      background-color: #0e76a8;
      color: #fff;
      border-radius: 50px;
      padding: 12px 50px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .btn-project-submit:hover {
      background: linear-gradient(135deg, #00b4d8, #0e76a8);
      color: white !important;
      transform: translateY(-1px);
    }

    .project-image-preview {
      width: 180px;
      height: 180px;
      border-radius: 15px;
      background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRqItMEHRi0-glvCU-WK_IttS5ehFZCG5qrQ&s');
      background-size: cover;
      background-position: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      margin: auto;
    }

    .counter {
      font-size: 0.9rem;
      color: #6c757d;
      text-align: right;
    }

    #featureImagesPreview div {
      position: relative;
      width: 120px;
      height: 120px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    #featureImagesPreview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    #featureImagesPreview button {
      position: absolute;
      top: 5px;
      right: 5px;
      background: rgba(220, 53, 69, 0.8);
      border: none;
      color: #fff;
      font-size: 20px;
      width: 38px;
      height: 37px;
      border-radius: 50%;
      cursor: pointer;
    }

    /* Responsive Layouts */
    @media (max-width: 767.98px) {
      .project-content {
        padding: 1rem;
      }

      .project-form-container {
        padding: 1.5rem;
      }

      .project-image-preview {
        width: 100%;
        height: 180px;
      }
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
      .project-content {
        padding: 1rem;
      }

      .project-form-container {
        padding: 1.5rem;
      }

      .project-image-preview {
        width: 90%;
        height: 180px;
      }
    }

    @media (min-width: 1025px) and (max-width: 1299px) {
      .project-content {
        margin-left: 250px;
        padding: 1rem 8rem;
        min-height: 100vh;
      }
    }

    @media (min-width: 1300px) {
      .project-content {
        margin-left: 173px;
        padding: 1rem 10rem;
        min-height: 100vh;
      }
    }
  </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="container project-content">
  <div class="project-header">
    <h1>Create New Project</h1>
    <p class="text-white">Fill the form to add a project with images.</p>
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


    <form method="POST" action="{{ route('admin.project.store') }}" class="project-form-container" enctype="multipart/form-data" id="projectForm">
    @csrf

    <div class="row mb-4">
      <div class="col-md-4 text-center">
        <div class="project-image-preview" id="projectImagePreview"></div>
      </div>
      <div class="col-md-8">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="project_image" class="project-label"><i class="bi bi-image me-1"></i>Project Main Image</label>
            <input type="file" name="project_image" id="project_image" class="form-control @error('project_image') is-invalid @enderror" accept="image/*" onchange="previewProjectImage(event)" required />
            <small class="text-muted d-block mt-2">JPEG, PNG, WebP, AVIF | Max 2MB</small>
            @error('project_image')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="feature_project_title" class="project-label"><i class="bi bi-type me-1"></i>Feature Project Title</label>
            <input type="text" name="feature_project_title" id="feature_project_title" class="form-control @error('feature_project_title') is-invalid @enderror" pattern="^[A-Za-z\s_\-\+\|\/]+$" required />
            @error('feature_project_title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="mt-3">
          <label for="feature_project_description" class="project-label"><i class="bi bi-card-text me-1"></i>Short Description (Max 100)</label>
          <textarea name="feature_project_description" id="feature_project_description" class="form-control @error('feature_project_description') is-invalid @enderror" maxlength="100" rows="2" oninput="updateCounter('feature_project_description',100)" required></textarea>
          <div class="counter"><span id="feature_project_description_counter">0</span>/100</div>
          @error('feature_project_description')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>

    <div class="mb-4">
      <label for="written_description" class="project-label"><i class="bi bi-file-earmark-text me-1"></i>Detailed Description (Max 1000)</label>
      <textarea name="written_description" id="written_description" class="form-control @error('written_description') is-invalid @enderror" maxlength="1000" rows="5" oninput="updateCounter('written_description',1000)" required></textarea>
      <div class="counter"><span id="written_description_counter">0</span>/1000</div>
      @error('written_description')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <label class="project-label"><i class="bi bi-images me-1"></i>Feature Images (Optional)</label>
        <input type="file" name="feature_images[]" id="feature_images_input" class="form-control d-none @error('feature_images') is-invalid @enderror" accept="image/*" multiple />
        <button type="button" class="btn btn-outline-primary mt-2" onclick="document.getElementById('feature_images_input').click();">Add Feature Images</button>
        <small class="text-muted d-block mt-2">JPEG, PNG, WebP, AVIF | Max 2MB each</small>
        <div id="featureImagesPreview" class="d-flex gap-2 flex-wrap mt-2"></div>
        @error('feature_images')
        <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
      </div>

      <div class="col-md-6">
        <label for="card_position" class="project-label"><i class="bi bi-layout-three-columns me-1"></i>Select Card Position</label>
        <select name="card_position" id="card_position" class="form-control @error('card_position') is-invalid @enderror" required>
          <option value="">-- Select Card --</option>
          <option value="first">First Card</option>
          <option value="second">Second Card</option>
          <option value="third">Third Card</option>
          <option value="fourth">Fourth Card</option>
        </select>
        @error('card_position')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="row g-4 mt-3">
      <div class="col-md-6">
        <label for="project_date" class="project-label"><i class="bi bi-calendar-event me-1"></i>Project Date</label>
        <input type="date" name="project_date" id="project_date" class="form-control @error('project_date') is-invalid @enderror" required />
        @error('project_date')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="col-md-6">
        <label for="address" class="project-label"><i class="bi bi-geo-alt me-1"></i>Address</label>
        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" maxlength="255" required />
        @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="text-center mt-4">
      <button type="submit" class="btn btn-project-submit">Add Project</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function previewProjectImage(event) {
    const input = event.target;
    const preview = document.getElementById('projectImagePreview');
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = e => {
        preview.style.backgroundImage = `url('${e.target.result}')`;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  function updateCounter(field, max) {
    document.getElementById(field + '_counter').innerText = document.getElementById(field).value.length;
  }

  let selectedFeatureImages = [];

  document.getElementById('feature_images_input').addEventListener('change', function(event) {
    const files = Array.from(event.target.files);
    files.forEach(file => {
      if (file.type.startsWith('image/')) {
        selectedFeatureImages.push(file);
      }
    });
    renderFeatureImages();
  });

  function renderFeatureImages() {
    const container = document.getElementById('featureImagesPreview');
    container.innerHTML = '';

    selectedFeatureImages.forEach((file, index) => {
      const reader = new FileReader();
      reader.onload = e => {
        const wrapper = document.createElement('div');
        const img = document.createElement('img');
        img.src = e.target.result;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.innerHTML = '&times;';
        btn.onclick = () => {
          selectedFeatureImages.splice(index, 1);
          renderFeatureImages();
        };
        wrapper.appendChild(img);
        wrapper.appendChild(btn);
        container.appendChild(wrapper);
      };
      reader.readAsDataURL(file);
    });
  }

  document.getElementById('projectForm').addEventListener('submit', function(e) {
    if (selectedFeatureImages.length) {
      const originalInput = document.getElementById('feature_images_input');
      if (originalInput) originalInput.remove();

      const input = document.createElement('input');
      input.type = 'file';
      input.name = 'feature_images[]';
      input.multiple = true;
      input.style.display = 'none';

      const dataTransfer = new DataTransfer();
      selectedFeatureImages.forEach(file => dataTransfer.items.add(file));
      input.files = dataTransfer.files;

      document.getElementById('projectForm').appendChild(input);
    }
  });

  setTimeout(() => {
    const alert = document.querySelector('.auto-dismiss');
    if (alert) alert.style.display = 'none';
  }, 5000);
</script>
</body>
</html>
