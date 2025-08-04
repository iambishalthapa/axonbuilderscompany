<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gallery - Axon Builder</title>
 
   <meta name="description" content="Browse our gallery of completed projects showcasing the craftsmanship and innovation of Axon Builder." />
  <meta name="keywords" content="Axon Builder gallery, construction projects, building showcase, architecture, engineering work, project photos" />
  <meta name="robots" content="index, follow" />
  <meta name="author" content="Axon Builder" />
    <link rel="canonical" href="https://www.axonbuilders.com.np/gallery" />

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

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap');

    html, body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f6f8;
      color: #333;
      overflow-x: hidden;
    }

    .gallery-hero {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      text-align: center;
      padding: 5rem 1rem 3rem;
    }

    .gallery-hero h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .gallery-hero p {
      font-size: 1.2rem;
      opacity: 0.9;
    }

    .category-bar {
      display: flex;
      gap: 1rem;
      justify-content: center;
      overflow-x: auto;
      padding: 1rem;
      background: #fff;
      border-bottom: 1px solid #ddd;
    }

    .category-bar a {
      padding: 0.6rem 1.2rem;
      background: #f0f2f5;
      border-radius: 999px;
      color: #333;
      text-decoration: none;
      font-weight: 500;
      white-space: nowrap;
      transition: background 0.3s, color 0.3s;
      flex-shrink: 0;
    }

    .category-bar a.active,
    .category-bar a:hover {
      background: #11abe3;
      color: #fff;
    }

    .carousel-container {
      padding: 4rem 1rem;
    }

    .gallery-page {
      display: none;
      
    }

    .gallery-page.active {
      display: block;
    }

    .image-card {
      border-radius: 18px;
      overflow: hidden;
      background: white;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      cursor: pointer;
      transition: transform 0.4s ease;
      aspect-ratio: 4 / 3;
      width: 100%;
    }

    .image-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
      border-radius: 18px;
    }

    .image-card:hover img {
      transform: scale(1.05);
    }

    .no-images-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 4rem 1rem;
      height: 100%;
    }

    .opening-card {
      background: white;
      border-radius: 1rem;
      box-shadow:
        inset 0 0 0px rgba(255, 255, 255, 0.1),
        0 0px 13px rgba(0, 119, 171, 0.5),
        0 0 0px rgba(17, 171, 227, 0.6);
      padding: 1.5rem;
      border: 1px solid;
      height: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      max-width: 480px;
      text-align: center;
    }

    .opening-card:hover {
      transform: translateY(-5px);
      box-shadow:
        inset 0 0 20px rgba(255, 255, 255, 0.1),
        0 25px 45px rgba(0, 119, 171, 0.5),
        0 0 30px rgba(17, 171, 227, 0.6);
    }

    .opening-card h5 {
      font-weight: 600;
    }

    .carousel-controls {
      margin-top: 2rem;
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    .carousel-controls button {
      width: 50px;
      height: 50px;
      border: 2px solid #11abe3;
      background: transparent;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s;
    }

    .carousel-controls button:disabled {
      border-color: #ccc;
      cursor: default;
    }

    .carousel-controls button:hover:not(:disabled) {
      background: #11abe3;
    }

    .carousel-controls button svg {
      stroke: #11abe3;
      stroke-width: 2;
      transition: stroke 0.3s;
    }

    .carousel-controls button:hover:not(:disabled) svg {
      stroke: #fff;
    }

    @media (max-width: 600px) {
      .gallery-hero h1 { font-size: 2rem; }
      .gallery-hero p { font-size: 1rem; }
    }

    .center-single-image {
      display: flex;
      justify-content: center;
    }

    .center-single-image .image-card {
      max-width: 400px;
    }
  </style>
</head>
<body>

@include('layouts.navigation')

<section class="gallery-hero">
  <h1>Our Gallery</h1>
  <p>Explore our projects and craftsmanship.</p>
</section>

<div class="category-bar">
  <a href="{{ route('gallery.show') }}" class="{{ request('category') ? '' : 'active' }}">All</a>
  @foreach($categories as $category)
    <a href="{{ route('gallery.show', ['category' => $category->id]) }}"
       class="{{ request('category') == $category->id ? 'active' : '' }}">
      {{ $category->name }}
    </a>
  @endforeach
</div>

<section class="carousel-container container">
  <div class="gallery-pages" id="galleryPages">
    @if(count($images))
      @php
        $chunks = array_chunk($images->toArray(), 8);
      @endphp
      @foreach($chunks as $pageIndex => $pageImages)
        <div class="gallery-page {{ $pageIndex === 0 ? 'active' : '' }}" data-page="{{ $pageIndex }}">
          <div class="row g-4 {{ count($pageImages) === 1 ? 'center-single-image' : '' }}">
            @foreach($pageImages as $image)
              <div class="{{ count($pageImages) === 1 ? 'col-12 col-md-6 col-lg-4' : 'col-12 col-sm-6 col-md-4 col-lg-3' }}">
                <div class="image-card">
                  <img src="{{ asset('storage/' . $image['image_path']) }}" alt="Gallery Image" loading="lazy">
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    @else
      <div class="no-images-wrapper">
        <div class="opening-card">
          <h5>No image found</h5>
          <p>Please check later.</p>
        </div>
      </div>
    @endif
  </div>

  @if(count($images) > 8)
    <div class="carousel-controls">
      <button id="prevBtn" onclick="prevSlide()" aria-label="Previous images">
        <svg viewBox="0 0 24 24" width="24" height="24">
          <polyline points="15 18 9 12 15 6" fill="none"></polyline>
        </svg>
      </button>
      <button id="nextBtn" onclick="nextSlide()" aria-label="Next images">
        <svg viewBox="0 0 24 24" width="24" height="24" style="transform: rotate(180deg);">
          <polyline points="15 18 9 12 15 6" fill="none"></polyline>
        </svg>
      </button>
    </div>
  @endif
</section>

@include('layouts.footer')



<script>
  const pages = [...document.querySelectorAll('.gallery-page')];
  let currentPage = 0;
  const totalPages = pages.length;

  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  function updateButtons() {
    if (prevBtn && nextBtn) {
      prevBtn.disabled = false;
      nextBtn.disabled = false;
    }
  }

  function showPage(page) {
    if (page < 0 || page >= totalPages) return;
    pages.forEach(p => p.classList.remove('active'));
    pages[page].classList.add('active');
    currentPage = page;
    updateButtons();
  }

  function nextSlide() {
    let nextPage = currentPage + 1;
    if (nextPage >= totalPages) {
      nextPage = 0;
    }
    showPage(nextPage);
  }

  function prevSlide() {
    let prevPage = currentPage - 1;
    if (prevPage < 0) {
      prevPage = totalPages - 1;
    }
    showPage(prevPage);
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') nextSlide();
    if (e.key === 'ArrowLeft') prevSlide();
  });

  updateButtons();
</script>

</body>
</html>
