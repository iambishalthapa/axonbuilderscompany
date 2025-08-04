<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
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

  <title>Career Details - Axon Builder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f9fafb;
      font-family: 'Inter', sans-serif;
      padding: 2rem 1rem;
    }
    .career-details {
      max-width: 1200px;
      margin: 2rem auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
      padding: 2rem 3rem;
      position: relative;
    }
    .career-title {
      font-weight: 700;
      color: #0077ab;
      margin-bottom: 0.5rem;
    }
    .badge-type {
      font-weight: 600;
      text-transform: uppercase;
      padding: 0.4em 0.8em;
      font-size: 0.85rem;
      border-radius: 20px;
    }
    .badge-full-time {
      background: #11abe3;
      color: white;
    }
    .badge-part-time {
      background: #0077ab;
      color: white;
    }
    .badge-intern {
      background: #00c851;
      color: white;
    }
    .section-title {
      font-weight: 600;
      color: #005f85;
      margin-top: 2rem;
      margin-bottom: 0.75rem;
      border-bottom: 1px solid #cbd5e1;
      padding-bottom: 0.3rem;
      font-size: 1.1rem;
    }
    .quick-info {
      background: #f1f5f9;
      padding: 1.5rem;
      border-radius: 10px;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .quick-info p {
      margin-bottom: 1rem;
    }
    .apply-btn {
      display: block;
      width: 100%;
      margin-bottom: 0.8rem;
      background: #0077ab;
      color: white;
      border: none;
      padding: 0.6rem 1rem;
      border-radius: 8px;
      text-align: center;
      text-decoration: none;
    }
    .apply-btn:hover {
      background: #005f85;
      color: white;
    }
    .btn-back-top {
      position: absolute;
      top: 2rem;
      right: 3rem;
      font-size: 0.95rem;
      color: #0077ab;
      text-decoration: none;
      font-weight: 500;
    }
    .btn-back-top:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  @include('layouts.navigation')

  <div class="career-details shadow-sm">
    
    <a href="{{ route('career') }}" class="btn-back-top">← Back to Careers</a>

    <h1 class="career-title">{{ $career->title }}</h1>

    <div class="badge 
      @if($career->type === 'full-time') badge-type badge-full-time
      @elseif($career->type === 'part-time') badge-type badge-part-time
      @elseif($career->type === 'intern') badge-type badge-intern
      @else badge-type bg-secondary text-white
      @endif
    ">
      {{ ucfirst($career->type) }}
    </div>

    <div class="row mt-4">
      <!-- Left Column -->
      <div class="col-md-8">
        <h5 class="section-title">Minimum Qualifications</h5>
        <p>{{ $career->minimum_qualifications }}</p>

        <h5 class="section-title">Job Description</h5>
        <p>{!! nl2br(e($career->description)) !!}</p>

        <h5 class="section-title">Responsibilities</h5>
        <p>{!! nl2br(e($career->responsibilities)) !!}</p>

        @if($career->others)
          <h5 class="section-title">Additional Information</h5>
          <p>{!! nl2br(e($career->others)) !!}</p>
        @endif
      </div>

      <!-- Right Column -->
      <div class="col-md-4 d-flex">
        <div class="quick-info w-100">
          <div>
            <p><strong>Location:</strong> {{ $career->location }}</p>
            <p><strong>Expiry Date:</strong> {{ \Carbon\Carbon::parse($career->expiry_date)->format('F j, Y') }}</p>
          </div>
          <div>
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hr@yourcompany.com" target="_blank" class="apply-btn">
              Apply via Gmail
            </a>

            <button class="apply-btn" onclick="copyEmail()">
              Copy HR Email
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>

  @include('layouts.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function copyEmail() {
      const email = 'hr@yourcompany.com';
      navigator.clipboard.writeText(email).then(function() {
        alert('HR email copied to clipboard: ' + email);
      }, function(err) {
        alert('Failed to copy email: ' + err);
      });
    }
  </script>
</body>
</html>
