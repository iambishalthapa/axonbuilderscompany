<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Send Newsletter - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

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

    .invalid-feedback {
      display: block;
      font-size: 0.875em;
      color: #dc3545;
    }

    #successAlert {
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

    #posterPreview {
      width: 100%;
      max-width: 172px;
      height: 173px;
      border-radius: 15px;
      background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRqItMEHRi0-glvCU-WK_IttS5ehFZCG5qrQ&s');
      background-size: cover;
      background-position: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Responsive Design */
    @media (min-width: 1025px) and (max-width: 1299px) {
      .main-content {
        margin-left: 250px;
        padding: 1rem 8rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }
    }

    @media (min-width: 1300px) {
      .main-content {
        margin-left: 173px;
        padding: 1rem 10rem;
        min-height: 100vh;
        transition: all 0.3s ease;
      }
    }

    @media (max-width: 767.98px) {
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

      #posterPreview {
        width: 90%;
        height: 180px;
        margin: 0 auto 1rem auto;
        border-radius: 10px;
      }
    }
  </style>
</head>
<body>

  @include('admin.admin_navigation')

  <div class="container main-content">
    <div class="page-header">
      <h1>Send Newsletter</h1>
      <p>Fill the form below to send a newsletter to all subscribers.</p>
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


    <form method="POST" action="{{ route('newsletter.admin.send') }}" enctype="multipart/form-data" class="form-section" id="newsletterForm" novalidate>
      @csrf

      <div class="row g-4">
        <div class="col-12 col-md-4 d-flex justify-content-center">
          <div id="posterPreview"></div>
        </div>

        <div class="col-12 col-md-8">
  <div class="row g-3">
    <div class="col-12">
      <label for="subject" class="form-label">
        <i class="bi bi-chat-left-text me-1"></i> Subject <small>(Required)</small>
      </label>
      <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
             class="form-control @error('subject') is-invalid @enderror"
             placeholder="Enter newsletter subject" required />
      @error('subject')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-12">
      <label for="poster" class="form-label">
        <i class="bi bi-image me-1"></i> Upload Poster/Image
      </label>
      <input type="file" id="poster" name="poster" accept="image/*"
             class="form-control @error('poster') is-invalid @enderror"
             onchange="previewPoster(event)" />
      <small class="text-muted">Optional. Recommended size: 600x400px</small>
      @error('poster')
      <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
  </div>
</div>
</div>

<div class="row mt-4">
  <div class="col-12">
    <label for="message" class="form-label">
      <i class="bi bi-envelope-paper me-1"></i> Message <small>(Optional)</small>
    </label>
    <textarea id="message" name="message" rows="5"
              class="form-control @error('message') is-invalid @enderror"
              placeholder="Write your message here...">{{ old('message') }}</textarea>
    @error('message')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>
</div>

      <div class="text-center mt-4">
        <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#confirmModal">Send Newsletter</button>
      </div>
    </form>
  </div>

  <!-- Confirmation Modal -->
  <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="confirmModalLabel">Confirm Send</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to send this newsletter to all subscribers?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-custom" onclick="submitNewsletterForm()">Yes, Send</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function previewPoster(event) {
      const input = event.target;
      const preview = document.getElementById('posterPreview');
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.style.backgroundImage = `url('${e.target.result}')`;
        };
        reader.readAsDataURL(input.files[0]);
      } else {
        preview.style.backgroundImage = "url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSRqItMEHRi0-glvCU-WK_IttS5ehFZCG5qrQ&s')";
      }
    }

    function submitNewsletterForm() {
      document.getElementById('newsletterForm').submit();
    }

    window.onload = function () {
      const successAlert = document.getElementById('successAlert');
      if (successAlert) {
        setTimeout(() => {
          successAlert.style.transition = 'opacity 1s ease';
          successAlert.style.opacity = '0';
          setTimeout(() => successAlert.remove(), 1000);
        }, 3000);
      }
       const errorAlert = document.getElementById('errorAlert');
  if (errorAlert) {
    setTimeout(() => {
      errorAlert.style.transition = 'opacity 1s ease';
      errorAlert.style.opacity = '0';
      setTimeout(() => errorAlert.remove(), 1000);
    }, 4000);
  }
    };
  </script>

</body>
</html>
