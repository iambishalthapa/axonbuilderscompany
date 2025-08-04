
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .featured-projects-section {
      min-height: 100vh;
      padding: 4rem 1rem;
      background-color: white;
      position: relative;
    }
    .section-title {
      font-size: 2.5rem;
      font-weight: bold;
      color: #11abe3;
      text-align: center;
    }
    .featureproject-hr {
      border: none;
      height: 4px;
      background: #11abe3;
      border-radius: 4px;
      box-shadow: 0 0 10px #11abe3, 0 0 20px #6610f2;
      width: 150px;
      margin: 0 auto 30px auto;
    }
    .stats-card {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      border-radius: 20px;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06), 0 10px 25px rgba(0, 119, 171, 0.35), 0 0 20px rgba(17, 171, 227, 0.4);
      color: white;
      height: 100%;
      display: flex;
      flex-direction: column;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
      overflow: hidden;
      position: relative;
    }
    .stats-card:hover {
      box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
    }
    .stats-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.05) 40%, transparent 80%);
      transform: rotate(25deg);
      animation: shineEffect 5s infinite;
      z-index: 1;
      pointer-events: none;
    }
    @keyframes shineEffect {
      0% { transform: translateX(-150%) rotate(25deg); }
      100% { transform: translateX(100%) rotate(25deg); }
    }
    .carousel-container {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }
    .project-slide {
      display: flex;
      flex-direction: column;
      height: 100%;
    }
    .product-img {
      width: 100%;
      height: 308px;
      object-fit: cover;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      transition: transform 0.3s ease;
    }
    .stats-card:hover .product-img {
      transform: scale(1.05);
    }
    .overlay-content {
      padding: 0.75rem 1rem;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex-grow: 1;
    }
    .overlay-content h4 {
      font-size: 1.2rem;
      font-weight: 700;
      margin: 0.5rem 0;
    }
    .overlay-content p {
      font-size: 0.95rem;
      color: #d0d8ff;
      line-height: 1.5;
    }
    .learn-more-btn {
      background: #fff;
      color: #11abe3;
      border: none;
      border-radius: 30px;
      padding: 8px 24px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s ease;
      margin-top: auto;
      align-self: center;
    }
    .learn-more-btn:hover {
      background: #0077ab;
      color: white;
    }
    .custom-carousel-controls {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 20px;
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
      transition: all 0.3s ease;
    }
    .custom-carousel-controls button:hover {
      background-color: #11abe3;
      box-shadow: 0 0 20px 8px #0077ab;
    }
    .custom-carousel-controls svg {
      width: 24px;
      height: 24px;
      stroke: #11abe3;
      stroke-width: 3;
      fill: none;
    }
    .custom-carousel-controls button:hover svg {
      stroke: white;
    }
    #productParticlesCanvas {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
      display: block;
    }
    @media (max-width: 767.98px) {
      .product-img {
        height: 250px;
      }
    }
  </style>
</head>
<body>
  <section class="featured-projects-section">
    <canvas id="productParticlesCanvas"></canvas>
    <div class="container">
      <h2 class="section-title">
        <span class="text-dark">Featured</span> <span style="color: #11abe3;">Projects</span>
      </h2>
      <hr class="featureproject-hr" />
      <p class="text-center mb-5" style="max-width: 600px; margin: 0 auto; color: #555;">
        Explore our main project categories. Hover over a card and browse featured projects.
      </p>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        @foreach ($groupedProjects as $key => $projects)
          <div class="col d-flex">
            <div class="stats-card w-100" data-category="{{ $key }}">
              <div id="productCarousel{{ ucfirst($key) }}" class="carousel slide carousel-container" data-bs-ride="carousel">
                <div class="carousel-inner">
                  @foreach ($projects as $index => $project)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                      <div class="project-slide">
                        <img src="{{ asset('storage/' . $project->project_image) }}" alt="{{ $project->feature_project_title }}" class="product-img" />
                        <div class="overlay-content">
                          <h4>{{ $project->feature_project_title }}</h4>
                          <p>{{ $project->feature_project_description }}</p>
                          <a href="{{ route('projects.show', $project->id) }}" class="learn-more-btn">Learn More</a>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
              <div class="custom-carousel-controls">
                <button data-bs-target="#productCarousel{{ ucfirst($key) }}" data-bs-slide="prev" aria-label="Previous Slide">
                  <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <button data-bs-target="#productCarousel{{ ucfirst($key) }}" data-bs-slide="next" aria-label="Next Slide">
                  <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

 
 
