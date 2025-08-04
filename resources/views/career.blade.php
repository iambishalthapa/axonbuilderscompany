<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Careers - Axon Builder</title>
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

    <meta name="description" content="Explore exciting career opportunities at Axon Builder. Join our innovative team and grow your career in a collaborative and future-forward environment." />
  <meta name="keywords" content="Axon Builder careers, job openings, software jobs, tech jobs, apply Axon Builder, work at Axon Builder" />
  <meta name="robots" content="index, follow" />
   <link rel="canonical" href="https://www.axonbuilders.com.np/career" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      background: #f9fafb;
      font-family: 'Inter', sans-serif;
    }

    .careers-wrapper {
      margin-top: 20px;
      padding: 2rem 0;
    }

    .careersection {
            background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
      text-align: center;
      padding: 5rem 1rem;
      margin-top: 1rem;
    }

    .hero-title {
      font-size: 2.5rem;
      font-weight: 700;
    }

    .hero-description {
      max-width: 700px;
          font-size: 0.8rem;
      line-height: 1.5;
         hyphens: auto;
         text-align: justify;
    word-spacing: normal;
      font-size: 1.1rem;
      color: #f0f0f0;
      margin: 0 auto 1.5rem auto;
    }

    .btn-apply {
      background: #fff;
      color: #11abe3;
      border-radius: 0.5rem;
      padding: 0.6rem 1.5rem;
      font-weight: 600;
      border: 2px solid #11abe3;
      transition: all 0.3s ease;
      box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.1),
    0 25px 45px rgba(0, 119, 171, 0.5),
    0 0 30px rgba(17, 171, 227, 0.6);
    }

    .btn-apply:hover {
          background: linear-gradient(135deg, #11abe3, #0077ab);
      color: #fff;
      border-color: #11abe3;
    }

    .opening-card {
      background: white;
      border-radius: 1rem;
      box-shadow: inset 0 0 0px rgba(255, 255, 255, 0.1),
    0 0px 13px rgba(0, 119, 171, 0.5),
    0 0 0px rgba(17, 171, 227, 0.6);
      padding: 1.5rem;
      border: 1px solid;
      height: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .opening-card:hover {
      transform: translateY(-5px);
      box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.1),
    0 25px 45px rgba(0, 119, 171, 0.5),
    0 0 30px rgba(17, 171, 227, 0.6);
    }

    .opening-card h5 {
      font-weight: 600;
    }

    /* Carousel controls styling */
    .custom-carousel-controls {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 25px;
      align-items: center;
      height: 60px;
    }

    .custom-carousel-controls button {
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

    .custom-carousel-controls button svg {
      width: 24px;
      height: 24px;
      stroke: #11abe3;
      stroke-width: 3;
      fill: none;
      filter: drop-shadow(0 0 6px #11abe3) drop-shadow(0 0 10px rgba(17, 171, 227, 0.6));
      transition: stroke 0.3s ease, filter 0.3s ease;
    }

    .custom-carousel-controls button:hover {
       background-color: #11abe3;
      border-color: #11abe3;
      box-shadow: 0 0 20px 8px #0077ab;
    }

    .custom-carousel-controls button:hover svg {
      stroke: white;
      filter: none;
    }

    /* Timeline styles (unchanged) */
    .timeline-container {
      position: relative;
      max-width: 1000px;
      margin: 4rem auto;
      padding: 0 1rem;
    }

    .timeline-line {
      position: absolute;
      width: 4px;
      background: #0077ab;
      top: 0;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      z-index: 0;
    }

    .timeline-step {
      position: relative;
      width: 50%;
      padding: 1rem 2rem;
      box-sizing: border-box;
    }

    .timeline-step-content {
       background: linear-gradient(135deg, #11abe3, #0077ab);
      color: white;
          font-size: 1rem;
      line-height: 1.5;
         hyphens: auto;
         
    word-spacing: normal;
      border-radius: 1rem;
      padding: 1.5rem;
      box-shadow:   inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      position: relative;
      z-index: 1;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .timeline-step-content:hover {
      transform: translateY(-4px);
      box-shadow:   inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
    }

    .timeline-step::before {
      content: attr(data-step);
      position: absolute;
      top: 20px;
      width: 36px;
      height: 36px;
      background: #0077ab;
      color: white;
      font-weight: bold;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2;
    }

    .timeline-step.left {
      left: 0;
      text-align: left;
    }

    .timeline-step.left::before {
      right: -18px;
    }

    .timeline-step.right {
      left: 50%;
      text-align: left;
    }

    .timeline-step.right::before {
      left: -18px;
    }

.apply-btn {
  border-radius: 50px;
  margin-top: 5px;
  padding: 0.75rem 2rem;
  font-weight: 600;
  background: linear-gradient(135deg, #11abe3, #0077ab);
  border: none;
  color: white !important;
  transition: background 0.3s ease, transform 0.2s ease;
}

/* Simple toast popup styling */
  #toast {
    visibility: hidden;
    min-width: 250px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 4px;
    padding: 12px;
    position: fixed;
    z-index: 1000;
    left: 50%;
    bottom: 40px;
    transform: translateX(-50%);
    font-size: 16px;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
  }
  #toast.show {
    visibility: visible;
    opacity: 1;
  }

    .apply-btn:hover {
      transform: scale(1.05);
    }

        /* Scroll to Top Button */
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
    backdrop-filter: blur(6px);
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

#scrollToTopBtn:hover {
    background: #0077ab;
    transform: scale(1.1);
}

/* Floating animation */
@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0); }
}

/* Show button */
#scrollToTopBtn.show {
    opacity: 1;
    pointer-events: auto;
}
/* Responsive Typography & Card Adjustments */
@media (max-width: 1199px) {
  .hero-title,
  h2 {
    font-size: 2rem;
  }
  .opening-card {
    max-width: 90%;
  }
}

@media (max-width: 1092px) {
  .hero-title,
  h2 {
    font-size: 1.9rem;
  }
}

@media (max-width: 993px) {
  .hero-title,
  h2 {
    font-size: 1.8rem;
  }
}

@media (max-width: 894px) {
  .hero-title,
  h2 {
    font-size: 1.7rem;
  }
}

@media (max-width: 795px) {
  .hero-title,
  h2 {
    font-size: 1.6rem;
  }
  .opening-card {
    padding: 1.2rem;
  }
}

@media (max-width: 696px) {
  .hero-title,
  h2 {
    font-size: 1.5rem;
  }
}

@media (max-width: 597px) {
  .hero-title,
  h2 {
    font-size: 1.4rem;
  }
}

@media (max-width: 498px) {
  .hero-title,
  h2 {
    font-size: 1.3rem;
  }
  .opening-card {
    max-width: 95%;
  }
}

@media (max-width: 399px) {
  .hero-title,
  h2 {
    font-size: 1.2rem;
  }
}

@media (max-width: 300px) {
  .hero-title,
  h2 {
    font-size: 1.1rem;
  }
}


/* Roadmap Layout Fix for Smaller Screens */
@media (max-width: 768px) {
  .timeline-step {
    width: 100% !important;
    padding-left: 2rem;
    padding-right: 2rem;
  }

  .timeline-step.left,
  .timeline-step.right {
    left: 0 !important;
    text-align: left !important;
  }

  .timeline-step.left::before,
  .timeline-step.right::before {
    left: -18px !important;
    right: auto !important;
  }

  .timeline-line {
    left: 18px !important;
    transform: none !important;
  }
}


 
  </style>
</head>
<body>

  @include('layouts.navigation')
     <button id="scrollToTopBtn" title="Back to top">
    <i class="bi bi-arrow-up-short"></i>
</button>

<div class="careersection">
  <h1 class="hero-title">Join Axon Builder</h1>
  <p class="hero-description">
    We are always looking for talented individuals to join our dynamic team. At Axon Builder, we believe in fostering growth, innovation, and providing opportunities to bring out the best in you.
  </p>
  <a href="{{ route('contact') }}" class="btn-apply mb-5">Contact Us</a>
</div>

<!-- Careers Heading -->
<h2 class="text-center mt-5 mb-4">Current <span style="color: #11abe3;">Career Openings</span></h2>

<!-- Careers Section -->
<div class="container careers-wrapper text-center">
  <div id="careerOpeningCarousel" class="carousel slide" data-bs-ride="carousel">
    <div id="toast">HR email address copied to clipboard!</div>
    <div class="carousel-inner">
      @forelse($careers as $index => $career)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
          <div class="opening-card mx-auto" style="max-width: 400px;">
            <h5>{{ $career->title }}</h5>
            <p><strong>Type:</strong> {{ ucfirst($career->type) }}</p>
            <p><strong>Location:</strong> {{ $career->location }}</p>
            <p><strong>Expiry:</strong> {{ \Carbon\Carbon::parse($career->expiry_date)->format('Y-m-d') }}</p>
            <p class="text-muted">{{ Str::limit($career->description, 100) }}</p>
            <a href="{{ route('career.show', $career->id) }}" class="btn btn-sm btn-outline-primary mt-2">View Details</a>

            {{-- Apply via Gmail --}}
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hr@yourcompany.com" target="_blank" class="btn apply-btn mt-2">
              Apply via Gmail
            </a>

            {{-- Copy HR Email --}}
            <button class="btn apply-btn mt-2" onclick="copyEmail()">
              Copy HR Email Address
            </button>
          </div>
        </div>
      @empty
        <div class="carousel-item active">
          <div class="opening-card mx-auto" style="max-width: 400px;">
            <h4>No open positions at the moment.</h4>
            <p>Please check back later or <a href="{{ route('contact') }}" style="color: #11abe3;">contact us</a> for inquiries.</p>
          </div>
        </div>
      @endforelse
    </div>

    @if($careers->count() > 1)
    <!-- Custom Carousel Controls -->
    <div class="custom-carousel-controls">
      <button type="button" data-bs-target="#careerOpeningCarousel" data-bs-slide="prev" aria-label="Previous">
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6" /></svg>
      </button>
      <button type="button" data-bs-target="#careerOpeningCarousel" data-bs-slide="next" aria-label="Next">
        <svg viewBox="0 0 24 24" style="transform: rotate(180deg);"><polyline points="15 18 9 12 15 6" /></svg>
      </button>
    </div>
    @endif

  </div>
</div>


    <!-- Recruitment Roadmap -->
    <h2 class="text-center mt-5 mb-4">Recruitment <span  style="color: #11abe3;">Roadmap</span></h2>
    <div class="timeline-container">
      <div class="timeline-line"></div>

      <div class="timeline-step left" data-step="1">
        <div class="timeline-step-content">
          <h5>Resume & Cover Letter Submission</h5>
          <p>Recruiters review resumes to assess candidates' qualifications, skills, and experience to determine if they match the job requirements.</p>
        </div>
      </div>
      <div class="timeline-step right" data-step="2">
        <div class="timeline-step-content">
          <h5>Email To The Selected Candidate</h5>
          <p>After the resume is reviewed, the recruiter will send an email to the selected candidate to invite them for an in-person interview.</p>
        </div>
      </div>
      <div class="timeline-step left" data-step="3">
        <div class="timeline-step-content">
          <h5>Invitation To In-Person Interview</h5>
          <p>The recruiter will conduct the in-person interview with the selected candidate.</p>
        </div>
      </div>
      <div class="timeline-step right" data-step="4">
        <div class="timeline-step-content">
          <h5>Final Placement</h5>
          <p>After the interview, the recruiter will consider the requirements and finally offer the job to the candidate.</p>
        </div>
      </div>
    </div>
  </div>

  @include('layouts.footer')


  <script>
  function copyEmail() {
    navigator.clipboard.writeText('hr@yourcompany.com').then(() => {
      const toast = document.getElementById('toast');
      toast.classList.add('show');
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);  // Toast visible for 3 seconds
    });
  }

  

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
    </script>


</body>
</html>
