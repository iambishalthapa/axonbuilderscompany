<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>About Us - Axon Builder</title>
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


  <!-- SEO Meta Tags -->
  <meta name="description" content="Discover how Axon Builder transforms visions into inspiring spaces through innovation, craftsmanship, and client-focused construction services." />
  <meta name="keywords" content="Axon Builder, construction company, engineering, architecture, sustainable building, project planning, general contractor" />
  <meta name="author" content="Axon Builder" />
  <meta name="robots" content="index, follow" />
  <link rel="canonical" href="https://www.axonbuilders.com.np/about-us" />

  <style>
   body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #fff;
      color: #333;
      overflow-x: hidden;
    }

    .about-hero {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      text-align: center;
      padding: 5rem 1rem;
      margin-top: 1rem;
    }

    .about-hero h1 {
      font-size: 2.5rem;
      font-weight: 700;
    }

    .about-hero p {
      max-width: 600px;
      margin: 1rem auto 0;
      font-size: 1.1rem;
      line-height: 1.6;
    }

    .trusted-quote {
      background: #f8f9fa;
      font-style: italic;
      text-align: center;
      padding: 2rem 1rem;
      font-size: 1.1rem;
    }

    .about-section {
      max-width: 1200px;
      margin: 4rem auto;
      padding: 0 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 3rem;
      flex-wrap: wrap;
    }

    .tilt-card {
      position: relative;
      width: 100%;
      max-width: 400px;
      height: 450px;
      border-radius: 20px;
      overflow: hidden;
      background-size: cover;
      background-position: center;
      transform-style: preserve-3d;
      transition: transform 0.3s ease;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
                  0 10px 25px rgba(0, 119, 171, 0.35),
                  0 0 20px rgba(17, 171, 227, 0.4);
      cursor: grab;
      user-select: none;
      flex-shrink: 0;
      z-index: 1;
    }

    .tilt-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.05) 40%, transparent 80%);
      transform: rotate(25deg);
      pointer-events: none;
      animation: axonSheen 4s infinite linear;
      z-index: 2;
      filter: blur(8px);
    }

    @keyframes axonSheen {
      0% { transform: translateX(-100%) rotate(25deg); }
      100% { transform: translateX(100%) rotate(25deg); }
    }

    .about-text {
      max-width: 600px;
      font-size: 1rem;
      line-height: 1.7;
      flex: 1 1 459px;
          font-size: 0.8rem;
      color: #555;
      line-height: 1.5;
         hyphens: auto;
         text-align: justify;
    word-spacing: normal;
    }

    .about-values {
      max-width: 1200px;
      margin: 4rem auto;
      padding: 0 1rem;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
    }

    .value-box {
      background: #fff;
      border: 1px solid black;
      border-radius: 30px;
      padding: 2rem;
      color: black;
      text-align: center;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .value-box:hover {
      transform: translateY(-5px);
      box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.1),
                  0 25px 45px rgba(0, 119, 171, 0.5),
                  0 0 30px rgba(17, 171, 227, 0.6);
    }

    .value-box h3 {
      color: #11abe3;
      margin-bottom: 0.5rem;
    }

    .team-intro {
      max-width: 1200px;
      margin: 4rem auto 6rem;
      padding: 0 1rem;
      text-align: center;
    }

    .team-img {
      height: 280px;
      width: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
      display: block;
    }

    .glass-card {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
                  0 10px 25px rgba(0, 119, 171, 0.35),
                  0 0 20px rgba(17, 171, 227, 0.4);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }

    .glass-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(13, 110, 253, 0.4);
    }

    .glass-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.05) 40%, transparent 80%);
      transform: rotate(25deg);
      animation: shineEffect 6s infinite linear;
      z-index: 1;
      pointer-events: none;
    }

    @keyframes shineEffect {
      0% { transform: translateX(-150%) rotate(25deg); }
      100% { transform: translateX(150%) rotate(25deg); }
    }

    .glass-card:hover .team-img {
      transform: scale(1.05);
    }

    .team-content {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 1rem;
    }

    .carousel-inner {
      min-height: 420px; /* fixed height to prevent jump */
    }

    .carousel-item {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .carousel-controls-wrapper {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 25px;
      align-items: center;
      height: 60px;
    }

    .carousel-controls-wrapper button {
      width: 48px;
      height: 48px;
      background-color: transparent;
      border: 2px solid #11abe3;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      padding: 0;
      transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .carousel-controls-wrapper button svg {
      width: 24px;
      height: 24px;
      stroke: #11abe3;
      stroke-width: 3;
      fill: none;
      filter: drop-shadow(0 0 6px #11abe3) drop-shadow(0 0 10px rgba(17, 171, 227, 0.6));
      transition: stroke 0.3s ease, filter 0.3s ease;
    }

    .carousel-controls-wrapper button:hover {
      background-color: #11abe3;
      border-color: #11abe3;
      box-shadow: 0 0 20px 8px #0077ab;
    }

    .carousel-controls-wrapper button:hover svg {
      stroke: white;
      filter: none;
    }

    .about-cta {
      position: relative;
      border: 1px solid;
      max-width: 800px;
      margin: 10rem auto 1rem;
      padding: 3rem 4rem;
      background: #f8f9fa;
      color: black;
      border-radius: 30px;
      text-align: center;
      overflow: visible;
      z-index: 0;
    }

    .about-cta .btn {
      background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      border: none;
      padding: 0.85rem 2.5rem;
      border-radius: 30px;
      font-weight: 700;
      font-size: 1.1rem;
      text-decoration: none;
      display: inline-block;
      transition: background 0.3s, color 0.3s;
      cursor: pointer;
    }

    .about-cta .btn:hover {
      background: #0077ab;
      box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.1),
                  0 25px 45px rgba(0, 119, 171, 0.5),
                  0 0 30px rgba(17, 171, 227, 0.6);
    }
.about-cta {
  position: relative;
  border: 1px solid;
  max-width: 800px;
  margin: 10rem auto 1rem;
  padding: 3rem 4rem;
  background: #f8f9fa;
  color: black;
  border-radius: 30px;
  text-align: center;
  overflow: visible;
  z-index: 0;
}

.about-cta img.decor-left{
  position: absolute;
  width: 450px; /* Adjust size as necessary */
  height: 350px; /* Maintain aspect ratio */
  filter: drop-shadow(0 0 8px rgba(0, 0, 0, 0.15));
  z-index: -1; /* Behind the content */
  pointer-events: none; /* Ignore mouse events */
  user-select: none; /* Prevent selection */
  opacity: 0; /* Start hidden for animation */
  transition: opacity 0.5s ease; /* Smooth transition for opacity */
}
.about-cta img.decor-right {
  position: absolute;
  width: 389px; /* Adjust size as necessary */
  height: 309px; /* Maintain aspect ratio */
  filter: drop-shadow(0 0 8px rgba(0, 0, 0, 0.15));
  z-index: -1; /* Behind the content */
  pointer-events: none; /* Ignore mouse events */
  user-select: none; /* Prevent selection */
  opacity: 0; /* Start hidden for animation */
  transition: opacity 0.5s ease; /* Smooth transition for opacity */
}



/* Animation classes */
.animate-left {
  animation: fadeScaleLeft 1.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.animate-right {
  animation: fadeScaleRight 1.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

/* Keyframes for animations */
@keyframes fadeScaleLeft {
  0% {
    opacity: 0;
    transform: translate(-50px, 0) scale(0.8);
  }
  100% {
    opacity: 1;
    transform: translate(0, 0) scale(1);
  }
}

@keyframes fadeScaleRight {
  0% {
    opacity: 0;
    transform: translate(50px, 0) scale(0.8);
  }
  100% {
    opacity: 1;
    transform: translate(0, 0) scale(1);
  }
}


    .about-cta img.decor-left {
      bottom: 0;
      right: 840px;
    }

    .about-cta img.decor-right {
      bottom: -9px;
      right: -396px;
    }

    #scrollToTopBtn {
      position: fixed;
      bottom: 30px;
      right: 20px;
      z-index: 1001;
      width: 48px;
      height: 48px;
      border: none;
      border-radius: 50%;
      background: #11abe3;
      color: white;
      font-size: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease, transform 0.3s ease;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      animation: float 2s ease-in-out infinite;
    }

    #scrollToTopBtn.show {
      opacity: 1;
      pointer-events: auto;
    }

    #scrollToTopBtn:hover {
      background: #0077ab;
      transform: scale(1.1);
    }

    @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-6px); }
      100% { transform: translateY(0); }
    }
    /* Base responsive adjustments */
body {
  font-size: 16px; /* Default for large screens */
}

.about-hero h1 {
  font-size: 2.5rem; 
}

.about-hero p, .trusted-quote, .about-text, .value-box p, .team-content p {
  font-size: 1.1rem; 
}



/* --- Media Queries --- */

/* ---------- Media Queries ---------- */

/* Smallest screens: 300px - 399px */
@media (max-width: 399px) {
  body {
    font-size: 13px;
  }

  .about-hero h1 {
    font-size: 1.5rem;
  }

  .about-hero p,
  .trusted-quote,
  .about-text,
  .value-box p,
  .team-content p {
    font-size: 0.9rem;
  }

  .tilt-card {
    height: 300px;
    max-width: 280px;
  }

  .value-box {
    padding: 1rem;
    border-radius: 20px;
  }
}

/* Small devices: 400px - 499px */
@media (min-width: 400px) and (max-width: 499px) {
  body {
    font-size: 14px;
  }

  .about-hero h1 {
    font-size: 1.8rem;
  }

  .about-hero p,
  .trusted-quote,
  .about-text,
  .value-box p,
  .team-content p {
    font-size: 1rem;
  }

  .tilt-card {
    height: 320px;
    max-width: 320px;
  }

  .value-box {
    padding: 1.2rem;
    border-radius: 22px;
  }
}

/* Medium devices: 500px - 767px */
@media (min-width: 500px) and (max-width: 767px) {
  body {
    font-size: 15px;
  }

  .about-hero h1 {
    font-size: 2rem;
  }

  .about-hero p,
  .trusted-quote,
  .about-text,
  .value-box p,
  .team-content p {
    font-size: 1rem;
  }

  .tilt-card {
    height: 350px;
    max-width: 350px;
  }

  .value-box {
    padding: 1.5rem;
    border-radius: 25px;
  }
}

/* Tablets: 768px - 1023px */
@media (min-width: 768px) and (max-width: 1023px) {
  body {
    font-size: 16px;
  }

  .about-hero h1 {
    font-size: 2.2rem;
  }
    .about-cta img.decor-left,
  .about-cta img.decor-right {
    display: none !important;
  }

  .about-hero p,
  .trusted-quote,
  .about-text,
  .value-box p,
  .team-content p {
    font-size: 1.05rem;
  }

  .tilt-card {
    height: 400px;
    max-width: 380px;
  }

  .value-box {
    padding: 2rem;
    border-radius: 28px;
  }
}

/* Large desktops: 1024px+ */
@media (max-width: 1024px) {
  body {
    font-size: 16px;
  }
  .about-cta {

    max-width: 618px
  
  }


    .about-cta img.decor-left {
  position: absolute;
         left: -316px;
        width: 367px;
        height: 273px;
        top: -7%;
  transform: translateY(-50%);
  pointer-events: none;
  user-select: none;
}

.about-cta img.decor-right {
  position: absolute;
      right: -199px;
        width: 210px;
        height: 252px;
        top: 2%;
        transform: translateY(-48%);
  pointer-events: none;
  user-select: none;
}

  .about-hero h1 {
    font-size: 2.5rem;
  }

  .about-hero p,
  .trusted-quote,
  .about-text,
  .value-box p,
  .team-content p {
    font-size: 1.1rem;
  }

  .tilt-card {
    height: 450px;
    max-width: 400px;
  }

  .value-box {
    padding: 2rem;
    border-radius: 30px;
  }



}
/* Large desktops: 1024px+ */
@media (min-width: 1028px) and (max-width: 1300px) {
  body {
    font-size: 16px;
  }

  .about-cta img.decor-left {
  position: absolute;
         left: -316px;
        width: 367px;
        height: 273px;
                top: -6%;
  transform: translateY(-50%);
  pointer-events: none;
  user-select: none;
}

.about-cta img.decor-right {
  position: absolute;
              right: -239px;
        width: 258px;
        height: 252px;
        top: 2%;
  transform: translateY(-50%);
  pointer-events: none;
  user-select: none;
}

  .about-hero h1 {
    font-size: 2.5rem;
  }

  .about-hero p,
  .trusted-quote,
  .about-text,
  .value-box p,
  .team-content p {
    font-size: 1.1rem;
  }

  .tilt-card {
    height: 450px;
    max-width: 400px;
  }

  .value-box {
    padding: 2rem;
    border-radius: 30px;
  }



}




/* ---------- Global Fixes for Small Screens ---------- */

/* Hide decor images below 800px */
@media (max-width: 799px) {
  .about-cta img.decor-left,
  .about-cta img.decor-right {
    display: none !important;
  }
}

/* Show only at exactly 912px width */
@media (width: 912px) {
  .about-cta img.decor-left,
  .about-cta img.decor-right {
    display: block !important; /* or inline/block/inline-block depending on your layout */
  }
      .about-cta {
        max-width: 560px;
    }
}

/* Carousel height consistency for small screens */
@media (max-width: 767px) {
  .carousel-wrapper {
    min-height: 300px; /* Adjust as needed */
    transition: min-height 0.3s ease;
  }
}

   
  </style>
</head>
<body>
  <!-- Navigation Include -->
  @include('layouts.navigation')
   <button id="scrollToTopBtn" title="Back to top">
    <i class="bi bi-arrow-up-short"></i>
</button>

  <section class="about-hero">
    <h1>Building Futures with Passion and Precision</h1>
    <p>Transforming visions into inspiring spaces with craftsmanship, technology, and commitment to quality.</p>
  </section>

  <section class="trusted-quote">
    "Crafting excellence while building trust and empowering communities."
  </section>

  <section class="about-section">
    <div class="tilt-card" id="tiltCard"
      style="background-image: url('{{ asset('images/projectaboutus.png') }}');"
      aria-label="Modern Construction Image">
    </div>

<div class="about-text">
  <h2>Who We Are</h2>
  <p>
   Founded in 2077 B.S. (2020 A.D.), Axon Builders Pvt. Ltd. is a trusted construction company based in Newroad, Pokhara, Nepal. We are a registered private limited company specializing in residential, commercial, and infrastructure construction across Gandaki Province and beyond.
<br>
As local builders in Pokhara, we bring deep knowledge of Nepal’s terrain and urban challenges. With more than 52% of Pokhara’s built-up area located on geologically sensitive land, including sinkhole-prone zones and steep hillsides, construction in the region demands a careful, engineering-first approach.
<br>
At Axon Builders, safety, sustainability, and structural integrity are at the heart of every project. We integrate seismic-resistant design, detailed soil testing, and customized foundation solutions based on site conditions. While only about 2.63% of building designs submitted in Pokhara fully meet the NBC 105:2020 earthquake safety standards, we go above and beyond to ensure full compliance.
<br>
Whether you’re building a house, commercial space, or infrastructure project, Axon Builders offers smart, safe, and reliable construction solutions in Pokhara and across Nepal. We are committed to raising the standard of construction with quality workmanship, technical excellence, and a deep respect for local conditions.
  </p>
</div>

  </section>

  <section class="about-values">
    <div class="value-box">
      <h3>Quality Craftsmanship</h3>
      <p>Every project showcases our attention to detail and superior structures.</p>
    </div>
    <div class="value-box">
      <h3>Technological Integration</h3>
      <p>We adopt modern construction methods and digital tools for precision and efficiency.</p>
    </div>
    <div class="value-box">
      <h3>Client-Centric Approach</h3>
      <p>We value open communication to exceed client expectations.</p>
    </div>
  </section>

 <section class="team-intro">
  <h2>Meet Our Team</h2>
  <p>Our diverse team of experts, engineers, and creative professionals.</p>

  <div id="teamCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
    <div class="carousel-inner">
      @if(!empty($content->team) && is_array($content->team))
        @foreach(array_chunk($content->team, 3) as $chunkIndex => $chunk)
          <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
            <div class="row g-4 justify-content-center">
              @foreach($chunk as $member)
                <div class="col-md-4 d-flex">
                  <div class="team-card glass-card w-100">
                    <div class="position-relative overflow-hidden rounded-top">
                      <img src="{{ asset('storage/' . $member['image']) }}" alt="{{ $member['name'] ?? 'Team Member' }}" class="team-img w-100">
                    </div>
                    <div class="team-content p-3 text-center">
                      <h4 class="mb-1 text-white">{{ $member['name'] ?? 'N/A' }}</h4>
                      <p class="text-light mb-0">{{ $member['role'] ?? 'N/A' }}</p>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endforeach
      @else
        <p class="text-muted">No team members found.</p>
      @endif
    </div>

    <div class="carousel-controls-wrapper">
      <button type="button" data-bs-target="#teamCarousel" data-bs-slide="prev" aria-label="Previous">
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6" /></svg>
      </button>
      <button type="button" data-bs-target="#teamCarousel" data-bs-slide="next" aria-label="Next">
        <svg viewBox="0 0 24 24" style="transform: rotate(180deg);"><polyline points="15 18 9 12 15 6" /></svg>
      </button>
    </div>
  </div>
</section>


  <section class="about-cta">
    <h2>Ready to Build With Us?</h2>
    <p>Partner with Axon Builder to transform your vision into reality with unmatched quality and dedication.</p>
    <a href="{{ route('contact') }}" class="btn">Contact Us Today</a>

    <!-- Decorative corner images -->
    <img src="{{ asset('images/aboutuscta2.png') }}" alt="Decorative Left" class="decor-left" aria-hidden="true" />
    <img src="{{ asset('images/aboutuscta1.png') }}" alt="Decorative Right" class="decor-right" aria-hidden="true" />
  </section>

  <!-- Footer Include -->
  @include('layouts.footer')

  <script>
    const tiltCard = document.getElementById('tiltCard');
    let autoRotate = true;

    function animateTilt() {
      if (autoRotate) {
        const time = Date.now() / 2000;
        const rotationX = Math.sin(time) * 15;
        const rotationY = Math.cos(time) * 15;
        tiltCard.style.transform = `rotateX(${rotationX}deg) rotateY(${rotationY}deg)`;
      }
      requestAnimationFrame(animateTilt);
    }
    animateTilt();

    tiltCard.addEventListener('mouseenter', () => autoRotate = false);
    tiltCard.addEventListener('mouseleave', () => autoRotate = true);


        const scrollBtn = document.getElementById("scrollToTopBtn");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            scrollBtn.classList.add("show");
        } else {
            scrollBtn.classList.remove("show");
        }
    });

    scrollBtn.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
    document.addEventListener('DOMContentLoaded', () => {
  const leftImg = document.querySelector('.decor-left');
  const rightImg = document.querySelector('.decor-right');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        if (entry.target.classList.contains('decor-left')) {
          entry.target.classList.add('animate-left');
        }
        if (entry.target.classList.contains('decor-right')) {
          entry.target.classList.add('animate-right');
        }
      } else {
        entry.target.classList.remove('animate-left', 'animate-right');
      }
    });
  }, {
    root: null,
    rootMargin: '0px',
    threshold: 0.1 // Trigger when 10% of the element is in view
  });

  // Observe the images
  observer.observe(leftImg);
  observer.observe(rightImg);
});

  </script>
</body>
</html>
