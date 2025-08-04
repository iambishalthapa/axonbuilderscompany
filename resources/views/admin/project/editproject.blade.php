<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Project - Admin Panel</title>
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

    .feature-images-container,
    #newFeatureImagesPreviewContainer {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 15px;
    }

    .feature-image-wrapper,
    .new-feature-image-preview {
      position: relative;
      width: 150px;
      height: 150px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      background-color: #fefefe;
    }

    .feature-image-wrapper img,
    .new-feature-image-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .delete-feature-image-btn {
      position: absolute;
      top: 6px;
      right: 6px;
      background: rgba(255, 0, 0, 0.7);
      border: none;
      color: white;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      font-weight: bold;
      cursor: pointer;
      display: flex;
      justify-content: center;
      align-items: center;
      transition: background 0.3s ease;
    }

    .delete-feature-image-btn:hover {
      background: rgba(255, 0, 0, 0.9);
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

      .feature-images-container {
        justify-content: center;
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
    <h1>Edit Project</h1>
    <p class="text-white">Update the form below to modify the project details.</p>
  </div>

  @if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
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

  <form method="POST" action="{{ route('admin.project.projects.update', $project->id) }}" enctype="multipart/form-data" class="project-form-container" id="editProjectForm">
    @csrf
    @method('PUT')

    <div class="row mb-4">
      <div class="col-md-4 text-center">
        <div class="project-image-preview" id="projectImagePreview" style="background-image: url('{{ $project->project_image ? asset('storage/' . $project->project_image) : 'https://via.placeholder.com/180x180.png?text=Project+Image' }}');"></div>
      </div>
      <div class="col-md-8">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="project_image" class="project-label"><i class="bi bi-image me-1"></i>Project Main Image</label>
            <input type="file" name="project_image" id="project_image" class="form-control @error('project_image') is-invalid @enderror" accept="image/*" onchange="previewImage(event)" />
            <small class="text-muted d-block mt-2">JPEG, PNG, WebP, AVIF | Max 2MB</small>
            @error('project_image')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-md-6">
            <label for="feature_project_title" class="project-label"> <i class="bi bi-type me-1"></i>Feature Project Title</label>
            <input type="text" name="feature_project_title" id="feature_project_title" class="form-control @error('feature_project_title') is-invalid @enderror" value="{{ old('feature_project_title', $project->feature_project_title) }}" required />
            @error('feature_project_title')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="mt-3">
          <label for="feature_project_description" class="project-label"><i class="bi bi-card-text me-1"></i>Short Description (Max 100)</label>
          <textarea name="feature_project_description" id="feature_project_description" class="form-control @error('feature_project_description') is-invalid @enderror" maxlength="100" rows="2" oninput="updateCounter('feature_project_description',100)" required>{{ old('feature_project_description', $project->feature_project_description) }}</textarea>
          <div class="counter"><span id="feature_project_description_counter">{{ strlen(old('feature_project_description', $project->feature_project_description)) }}</span>/100</div>
          @error('feature_project_description')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>

    <div class="mb-4">
      <label for="written_description" class="project-label"><i class="bi bi-file-earmark-text me-1"></i>Detailed Description (Max 1000)</label>
      <textarea name="written_description" id="written_description" class="form-control @error('written_description') is-invalid @enderror" maxlength="1000" rows="5" oninput="updateCounter('written_description',1000)" required>{{ old('written_description', $project->written_description) }}</textarea>
      <div class="counter"><span id="written_description_counter">{{ strlen(old('written_description', $project->written_description)) }}</span>/1000</div>
      @error('written_description')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="row g-4">
      <div class="col-md-6">
        <label for="card_position" class="project-label"> <i class="bi bi-layout-three-columns me-1"></i>Card Position</label>
        <select name="card_position" id="card_position" class="form-control @error('card_position') is-invalid @enderror" required>
          <option value="first" {{ old('card_position', $project->card_position) == 'first' ? 'selected' : '' }}>First</option>
          <option value="second" {{ old('card_position', $project->card_position) == 'second' ? 'selected' : '' }}>Second</option>
          <option value="third" {{ old('card_position', $project->card_position) == 'third' ? 'selected' : '' }}>Third</option>
          <option value="fourth" {{ old('card_position', $project->card_position) == 'fourth' ? 'selected' : '' }}>Fourth</option>
        </select>
        @error('card_position')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="col-md-6">
        <label for="project_date" class="project-label"><i class="bi bi-calendar-event me-1"></i>Project Date</label>
        <input type="date" name="project_date" id="project_date" class="form-control @error('project_date') is-invalid @enderror" value="{{ old('project_date', $project->project_date ? \Carbon\Carbon::parse($project->project_date)->format('Y-m-d') : '') }}" required />
        @error('project_date')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>

    <div class="mt-4">
      <label for="address" class="project-label">  <i class="bi bi-geo-alt me-1"></i>Address</label>
      <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" maxlength="255" value="{{ old('address', $project->address) }}" required />
      @error('address')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="mt-5">
      <label class="project-label">  <i class="bi bi-images me-1"></i>Existing Feature Images</label>
      <div class="feature-images-container" id="existingFeatureImagesContainer">
        @forelse ($project->featureImages as $featureImage)
          <div class="feature-image-wrapper" data-image-id="{{ $featureImage->id }}">
            <img src="{{ asset('storage/' . $featureImage->image_path) }}" alt="Feature Image {{ $featureImage->id }}">
            <button type="button" class="delete-feature-image-btn" onclick="markFeatureImageForDeletion({{ $featureImage->id }})">&times;</button>
            <input type="hidden" name="existing_feature_images[]" value="{{ $featureImage->id }}" />
          </div>
        @empty
          <p class="text-muted">No feature images uploaded yet.</p>
        @endforelse
      </div>
    </div>

 <div class="mt-4">
  <label for="feature_images" class="project-label"> <i class="bi bi-images me-1"></i>Add New Feature Images</label>
  <input type="file" name="feature_images[]" id="feature_images" multiple accept="image/*" class="form-control" onchange="previewNewFeatureImages(event)" />
  <div class="feature-images-container" id="newFeatureImagesPreviewContainer"></div>
  <input type="hidden" name="deleted_feature_images" id="deleted_feature_images" value="" />
</div>


    <div class="text-center mt-4">
      <button type="submit" class="btn btn-project-submit">Update Project</button>
    </div>

  </form>
</div>

<script>
  function previewImage(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('projectImagePreview').style.backgroundImage = `url(${e.target.result})`;
      }
      reader.readAsDataURL(input.files[0]);
    }
  }

  function updateCounter(textareaId, max) {
    const textarea = document.getElementById(textareaId);
    const counter = document.getElementById(textareaId + '_counter');
    counter.textContent = textarea.value.length;
  }

  const deletedFeatureImageIds = new Set();
  function markFeatureImageForDeletion(imageId) {
    deletedFeatureImageIds.add(imageId);
    const imageDiv = document.querySelector(`.feature-image-wrapper[data-image-id="${imageId}"]`);
    if (imageDiv) imageDiv.remove();
    document.getElementById('deleted_feature_images').value = Array.from(deletedFeatureImageIds).join(',');
  }

 function previewNewFeatureImages(event) {
  const files = Array.from(event.target.files);
  const previewContainer = document.getElementById('newFeatureImagesPreviewContainer');
  previewContainer.innerHTML = '';

  files.forEach((file, index) => {
    if (!file.type.startsWith('image/')) return;

    const reader = new FileReader();
    reader.onload = function(e) {
      const wrapper = document.createElement('div');
      wrapper.classList.add('feature-image-wrapper', 'new-feature-image-preview');
      wrapper.dataset.index = index;

      const img = document.createElement('img');
      img.src = e.target.result;

      const deleteBtn = document.createElement('button');
      deleteBtn.type = 'button';
      deleteBtn.className = 'delete-feature-image-btn';
      deleteBtn.innerHTML = '&times;';
      deleteBtn.onclick = function () {
        // Remove from preview
        wrapper.remove();
        // Clear corresponding input file by creating a new FileList (not directly possible, so reset input)
        const fileInput = document.getElementById('feature_images');
        const dataTransfer = new DataTransfer();
        files.forEach((f, i) => {
          if (i !== index) dataTransfer.items.add(f);
        });
        fileInput.files = dataTransfer.files;
      };

      wrapper.appendChild(img);
      wrapper.appendChild(deleteBtn);
      previewContainer.appendChild(wrapper);
    };
    reader.readAsDataURL(file);
  });
}

</script>

</body>
</html>
