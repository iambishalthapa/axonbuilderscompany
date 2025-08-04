

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    .axon-services-section {
      position: relative;
      min-height: 100vh;
      padding: 4rem 1rem;
      overflow: visible;
    }

    #tsparticles-second {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
      background: transparent;
    }

    .axon-container {
      position: relative;
      z-index: 1;
    }

    .axon-service-title {
      font-size: 2.5rem;
      font-weight: bold;
      color: #0d6efd;
      margin-bottom: 10px;
      text-align: center;
    }

    .axon-service-short-desc {
      font-size: 1.2rem;
      color: #555;
      text-align: center;
      margin-bottom: 30px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .axon-servicesection-hr {
     border: none;
  height: 4px;
  background: #11abe3;
  border-radius: 4px;
  box-shadow:
    0 0 10px rgba(17, 171, 227, 0.6),
    0 0 18px rgba(0, 119, 171, 0.5),
    0 0 25px rgba(17, 171, 227, 0.4);
  width: 300px;
  margin: 0 auto;
  display: block;

      width: 150px;
      margin: 0 auto 19px auto;
    }

    .carousel-inner .carousel-item > .row {
      display: flex;
      justify-content: center;
      align-items: stretch;
      gap: 30px;
      transition: transform 0.6s ease-in-out;
      flex-wrap: nowrap;
    }

    @media (max-width: 991.98px) {
      .carousel-inner .carousel-item > .row {
        flex-wrap: wrap;
        justify-content: center;
      }
    }

    .bg-img {
      position: absolute;
      width: 306px;
      height: 312px;
      object-fit: contain;
      pointer-events: none;
      user-select: none;
      z-index: 0;
      opacity: 1;
      transition: transform 0.3s ease;
    }

    .top-left { top: -3px; left: -64px; transform: rotate(-270deg); }
    .left-middle { top: 49%; left: -88px; transform: translateY(-50%); }
    .bottom-left { bottom: 0; left: 0; transform: rotate(160deg); }
    .top-right { top: 0; right: 0; transform: rotate(-20deg); }
    .right-middle { top: 50%; right: 0; transform: translateY(-50%); }
    .bottom-right { bottom: 0; right: 0; transform: rotate(-20deg); }

    .carousel-inner .carousel-item > .row > [class*='col-'] {
      display: flex;
      flex-direction: column;
      flex: 1 1 0;
      max-width: 300px;
    }

    .axon-stats-card {
      position: relative;
      background: linear-gradient(135deg, #11abe3, #0077ab);
      border-radius: 20px;
      overflow: hidden;
     box-shadow:
  inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      color: white;
      min-height: 360px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
      padding: 0;
      cursor: pointer;
      transition: box-shadow 0.3s ease;
    }

    .axon-stats-card::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
    background: linear-gradient(
    45deg,
    rgba(255, 255, 255, 0.15) 0%,
    rgba(255, 255, 255, 0.05) 40%,
    transparent 80%
  );
  transform: rotate(25deg);
  animation: shineEffect 5s infinite; /* slower animation */
  z-index: 2;
  pointer-events: none;
}
  
  @keyframes shineEffect {
    
      0% {
  transform: translateX(-150%) rotate(25deg);
}

      100% {
        transform: translateX(100%) rotate(25deg);
      }
    }


    .axon-stats-card:hover {
      box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
    }

    .axon-service-img {
      width: 100%;
      height: 280px;
      object-fit: cover;
      display: block;
      border-radius: 0;
      flex-shrink: 0;
      transition: transform 0.3s ease;
    }

    .axon-stats-card:hover .axon-service-img {
      transform: scale(1.05);
    }

    .axon-overlay-content {
      padding: 1rem;
      flex-grow: 1;
      text-align: center;
      border-radius: 0 0 20px 20px;
      display: flex;
      flex-direction: column;
      justify-content: center !important;
    }

    .servicetitle {
       font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    }

    .servicedesc {
      font-size: 1rem;
      color: #d0d8ff;
      margin-bottom: 0;
    }

    .read-more-btn {
      background-color: white;
      color: #11abe3;
      border: none;
      padding: 6px 20px;
      font-weight: 600;
      border-radius: 20px;
      transition: all 0.3s ease;
      margin-top: 12px;
      max-width: 140px;
      margin-left: auto;
      margin-right: auto;
      display: block;
    }

    .read-more-btn:hover {
      background-color: #0077ab;
      color: white;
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
  filter: 
    drop-shadow(0 0 6px #11abe3)
    drop-shadow(0 0 10px rgba(17, 171, 227, 0.6)); /* Matching 2nd shadow */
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
    /* Change this: */
/* .read-more-btn { ... } */

/* To this: */
.read-more-btn,
a.read-more-btn {
  background-color: white;
  color: #11abe3;
  border: none;
  padding: 6px 20px;
  font-weight: 600;
  border-radius: 20px;
  transition: all 0.3s ease;
  margin-top: 12px;
  max-width: 140px;
  margin-left: auto;
  margin-right: auto;
  display: block;
  text-align: center;
  text-decoration: none; /* make sure link looks like a button */
  cursor: pointer;
}

.read-more-btn:hover,
a.read-more-btn:hover {
  background-color: #0077ab;
  color: white;
  text-decoration: none;
}


    @media (max-width: 991.98px) {
      .carousel-inner .carousel-item > .row > [class*='col-'] {
        max-width: 45%;
        flex: 1 1 45%;
      }
      .axon-stats-card { min-height: 480px; }
      .axon-service-img { height: 300px; }
    }

    @media (max-width: 576px) {
      .carousel-inner .carousel-item > .row {
        flex-direction: column;
        gap: 20px;
      }
      .carousel-inner .carousel-item > .row > [class*='col-'] {
        max-width: 100%;
        flex: none;
      }
      .axon-stats-card { min-height: 480px; }
      .axon-service-img { height: 300px; }
      .axon-overlay-content { padding: 0.75rem 1rem; }
      .servicetitle { font-size: 1.3rem; }
      .servicedesc { font-size: 0.95rem; }
      .read-more-btn {
        max-width: 120px;
        padding: 5px 15px;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

<section id="services-section"  class="axon-services-section">
  <div id="tsparticles-second"></div>

  <div class="axon-container">
      
    <h2 class="axon-service-title">
      <span class="text-dark">Our</span> <span style="color: #11abe3;">Services</span>
    </h2>

    <hr class="axon-servicesection-hr" />
    <p class="axon-service-short-desc">Discover our wide range of services tailored to meet your needs with quality and expertise.</p>

    <div id="serviceCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
      <div class="carousel-inner">

        @foreach ($services->chunk(3) as $chunkIndex => $chunk)
          <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
            <div class="row justify-content-center">

              @foreach ($chunk as $service)
                <div class="col-md-6 col-lg-4 mb-3">
                  <div class="axon-stats-card">
                    <img src="{{ asset('databaseimages/services/' . $service->services_image) }}" alt="{{ $service->services_title }}" class="axon-service-img" />
                    <div class="axon-overlay-content">
                      <h4 class="servicetitle">{{ $service->services_title }}</h4>
                      <p class="servicedesc">{{ $service->short_description }}</p>
                      <a href="{{ route('services.show', $service->id) }}" class="read-more-btn">Read More</a>
                    </div>
                  </div>
                </div>
              @endforeach

            </div>
          </div>
        @endforeach

      </div>

      <div class="carousel-controls-wrapper">
        <button type="button" data-bs-target="#serviceCarousel" data-bs-slide="prev" aria-label="Previous">
          <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6" /></svg>
        </button>
        <button type="button" data-bs-target="#serviceCarousel" data-bs-slide="next" aria-label="Next">
          <svg viewBox="0 0 24 24" style="transform: rotate(180deg);"><polyline points="15 18 9 12 15 6" /></svg>
        </button>
      </div>

    </div>
  </div>
</section>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    tsParticles.load("tsparticles-second", {
      fullScreen: { enable: false },
      fpsLimit: 60,
      background: { color: "transparent" },
      particles: {
        number: { value: 90, density: { enable: true, area: 900 } },
        color: { value: "#11abe3" },
        shape: { type: "circle" },
        opacity: {
          value: 0.3,
          random: true,
          anim: { enable: true, speed: 1, opacity_min: 0.1, sync: false }
        },
        size: {
          value: 3,
          random: { enable: true, minimumValue: 1 }
        },
        move: {
          enable: true,
          speed: 1,
          direction: "none",
          outModes: { default: "out" }
        }
      },
      interactivity: {
        events: {
          onHover: { enable: true, mode: "grab" },
          resize: true
        },
        modes: {
          grab: { distance: 150, line_linked: { opacity: 0.2 } }
        }
      },
      detectRetina: true
    });
  });
  document.addEventListener("DOMContentLoaded", () => {
  const hash = window.location.hash;
  if (hash === "#services-section") {
    const el = document.querySelector(hash);
    if (el) {
      el.scrollIntoView({ behavior: "smooth" });
    }
  }
});

</script>

