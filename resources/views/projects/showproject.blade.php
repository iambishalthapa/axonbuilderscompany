<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $project->feature_project_title }} - Project Details</title>
    <!-- Meta Description -->
  <meta name="description" content="{{ Str::limit(strip_tags($project->feature_project_description), 160) }}" />
  <meta name="keywords" content="{{ $project->feature_project_title }}, construction project, Axon Builder, architecture, civil engineering" />
  <meta name="author" content="Axon Builder" />
  <link rel="canonical" href="{{ route('projects.show', $project->id) }}" />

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


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f9fbfc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }

    /* Top Title Section */
    .project-header {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      padding: 3rem 1rem;
      color: white;
      text-align: center;
      border-bottom: 1px solid #dee2e6;
    }

    .project-header h1 {
      font-weight: 600;
      font-size: 2.25rem;
      margin-bottom: 0.5rem;
      color: white;
    }

    .project-header p {
      font-size: 1.1rem;
      color: white;
      max-width: 700px;
      margin: 0 auto;
      font-weight: 400;
    }

    .container.project-details {
      margin-top: 3rem;
      margin-bottom: 4rem;
    }

    .back-btn-wrapper {
  display: flex;
  justify-content: flex-end;
}

    .back-btn {
      margin: 1rem;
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
    .back-btn:hover {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: #fff;
      text-decoration: none;
      box-shadow:inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
    }

    .left-column {
      padding-right: 2rem;
    }

    .written-description {
      font-size: 1.05rem;
      line-height: 1.7;
       hyphens: auto;
         text-align: justify;
    word-spacing: normal;
      color: #444;
      white-space: pre-line;
    }

    .meta-info-card {
      padding: 1.5rem;
      font-size: 1rem;
      border: 1px solid;
      color: #333;
      margin-bottom: 2rem;
      border-radius: 12px;
      
    }
    .meta-info-card p {
      margin-bottom: 0.8rem;
      font-weight: 600;
    }
    .meta-info-card span {
      font-weight: 400;
      color: #555;
    }

    .right-column .card {
      border-radius: 12px;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      margin-bottom: 1.8rem;
    }

    .feature-image-card img {
      border-radius: 12px;
      width: 100%;
      height: auto;
      max-height: 320px;
      object-fit: cover;
      display: block;
      margin: 0 auto;
      max-width: 100%;
    }

    #projectGalleryCarousel {
      border-radius: 12px;
      overflow: hidden;
    }
    #projectGalleryCarousel .carousel-inner img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 12px;
    }

    .custom-carousel-controls {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 15px;
      align-items: center;
      height: 60px;
      padding: 0 10px;
      box-sizing: border-box;
      flex-wrap: nowrap;
    }
    .custom-carousel-controls button {
      width: 48px;
      height: 48px;
      background-color: white;
      border: 2px solid #11abe3;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      padding: 0;
      transition: background-color 0.3s ease, border-color 0.3s ease;
      flex-shrink: 0;
    }
    .custom-carousel-controls button svg {
      width: 24px;
      height: 24px;
      stroke: #11abe3;
      stroke-width: 3;
      fill: none;
      filter:
        drop-shadow(0 0 6px #11abe3)
        drop-shadow(0 0 10px rgba(17, 171, 227, 0.6));
      transition: stroke 0.3s ease, filter 0.3s ease;
    }
    .custom-carousel-controls button:hover {
      background-color: #11abe3;
      border-color: #11abe3;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
    }
    .custom-carousel-controls button:hover svg {
      stroke: white;
      filter: none;
    }

    @media (max-width: 991.98px) {
      .left-column {
        padding-right: 0;
        margin-bottom: 2rem;
      }
      .right-column {
        width: 100% !important;
      }
      #projectGalleryCarousel .carousel-inner img {
        height: 180px;
      }
    }
  </style>
</head>
<body>
  {{-- Navigation --}}
  @include('layouts.navigation')

  <!-- Top Centered Title + Description Section -->
  <section class="project-header">
    <h1>{{ $project->feature_project_title }}</h1>
    <p>{{ $project->feature_project_description }}</p>
  </section>

  <div class="container project-details">
    <div class="back-btn-wrapper">
    <a href="{{ route('projects.index') }}" class="back-btn">&larr; Back to Projects</a>
  </div>

    <div class="row">
      <!-- Left column: meta info and description -->
      <div class="col-lg-7 left-column">
        <div class="meta-info-card" >
          <p style="color: #11abe3;">Project Date: <span>{{ $project->project_date }}</span></p>
          <p style="color: #11abe3;">Address: <span>{{ $project->address }}</span></p>
        </div>

        <div class="written-description">
          {!! nl2br(e($project->written_description)) !!}
        </div>
      </div>

      <!-- Right column: feature image and carousel -->
      <div class="col-lg-5 right-column">
        <div class="card feature-image-card mb-4">
          <img src="{{ asset('storage/' . $project->project_image) }}" alt="{{ $project->feature_project_title }}" loading="lazy" />
        </div>

        @if($project->featureImages && $project->featureImages->count() > 0)
          <div class="card p-3">
            <div id="projectGalleryCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="7000">
              <div class="carousel-inner">
                @foreach($project->featureImages as $key => $image)
                  <div class="carousel-item @if($key == 0) active @endif">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Additional image {{ $key + 1 }}" loading="lazy" />
                  </div>
                @endforeach
              </div>

              <!-- Custom controls -->
              <div class="custom-carousel-controls">
                <button type="button" data-bs-target="#projectGalleryCarousel" data-bs-slide="prev" aria-label="Previous Slide">
                  <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                  </svg>
                </button>
                <button type="button" data-bs-target="#projectGalleryCarousel" data-bs-slide="next" aria-label="Next Slide">
                  <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Footer --}}
  @include('layouts.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var myCarouselEl = document.querySelector('#projectGalleryCarousel');
      if(myCarouselEl){
        var carousel = bootstrap.Carousel.getInstance(myCarouselEl);
        if (!carousel) {
          carousel = new bootstrap.Carousel(myCarouselEl, {
            interval: 7000,
            ride: 'carousel'
          });
        } else {
          carousel.interval = 7000;
        }
      }
    });
  </script>
</body>
</html>
