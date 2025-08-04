{{-- resources/views/services/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $service->services_title }} - Service Details</title>
  
  <link rel="canonical" href="{{ route('services.show', $service->id) }}" />
  
<!-- Standard Favicons for Browsers and Google Search -->
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
<link rel="icon" type="image/x-icon" href="/favicon.ico">

<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

<!-- Android Icons -->
<link rel="icon" type="image/png" sizes="192x192" href="/android-chrome-192x192.png">
<link rel="icon" type="image/png" sizes="512x512" href="/android-chrome-512x512.png">

<!-- Web Manifest for PWA -->
<link rel="manifest" href="/site.webmanifest">

   <meta name="description" content="{{ Str::limit(strip_tags($service->short_description), 160) }}" />
  <meta name="keywords" content="{{ $service->services_title }}, construction services, Axon Builder services, {{ strtolower($service->category ?? 'engineering') }}" />
  <meta name="author" content="Axon Builder" />


  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background: #fff;
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      color: #343a40;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .service-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      padding: 3rem 1rem;
      color:white;
      text-align: center;
      border-bottom: 1px solid #dee2e6;
    }

    .service-header h1 {
      font-weight: 600;
      font-size: 2.25rem;
      margin-bottom: 0.5rem;
      color: white ;
    }

    .service-header p {
      font-size: 1.1rem;
      color: white;
      max-width: 700px;
      margin: 0 auto;
    }

    .service-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      padding: 2rem;
      margin-top: 3rem;
      margin-bottom: 4rem;
    }

    .service-image {
      width: 100%;
      border-radius: 12px;
      object-fit: cover;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
    }

    .service-title {
      font-size: 1.8rem;
      font-weight: 600;
      margin-top: 1rem;
      margin-bottom: 0.5rem;
      color: #11abe3;
    }

    .service-short {
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 1.5rem;
    }

    .service-description {
      font-size: 1rem;
      line-height: 1.8;
      color: #495057;
       hyphens: auto;
         text-align: justify;
    word-spacing: normal;
      white-space: pre-line;
      border-left: 4px solid #0077ab;
      padding-left: 1rem;
      background: #f9fafb;
      padding-top: 1rem;
      padding-bottom: 1rem;
      border-radius: 8px;
    }

    .btn-back {
      margin-top: 2rem;
      font-weight: 500;
      color: #11abe3;
      border: 1px solid #11abe3;
      border-radius: 50px;
      padding: 0.5rem 1.5rem;
      background: transparent;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-back:hover {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: #fff;
      text-decoration: none;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
    }

    footer {
      margin-top: auto;
    }
  </style>
</head>
<body>

  {{-- Navigation --}}
  @include('layouts.navigation')

  {{-- Header --}}
  <header class="service-header">
    <h1>{{ $service->services_title }}</h1>
    <p>{{ $service->short_description }}</p>
  </header>

  {{-- Main Content --}}
  <div class="container">
    <div class="service-card">
      <div class="row g-4 align-items-start">
        <div class="col-md-5">
          <img 
            src="{{ asset('databaseimages/services/' . $service->services_image) }}" 
            alt="{{ $service->services_title }}" 
            class="service-image"
            loading="lazy"
          />
        </div>

        <div class="col-md-7">
          <h2 class="service-title">About This Service</h2>
          <p class="service-short">{{ $service->short_description }}</p>

          <div class="service-description">
            {!! nl2br(e($service->written_description)) !!}
          </div>

          <a href="{{ url()->previous() }}" class="btn-back" aria-label="Back to Services">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- Footer --}}
  @include('layouts.footer')

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
