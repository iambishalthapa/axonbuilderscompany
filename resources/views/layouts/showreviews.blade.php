

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    .review-section {
      position: relative;
      min-height: 100vh;
      padding: 4rem 1rem;
      overflow: visible;
    }

    #review-particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
      background: transparent;
    }

    .review-container {
      position: relative;
      z-index: 1;
    }

    .review-title {
      font-size: 2.5rem;
      font-weight: bold;
      color: #0d6efd;
      margin-bottom: 10px;
      text-align: center;
    }

    .review-subtitle {
      font-size: 1.2rem;
      color: #555;
      text-align: center;
      margin-bottom: 30px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .review-hr {
      border: none;
      height: 4px;
      background: #11abe3;
      border-radius: 4px;
      box-shadow:
        0 0 10px rgba(17, 171, 227, 0.6),
        0 0 18px rgba(0, 119, 171, 0.5),
        0 0 25px rgba(17, 171, 227, 0.4);
      width: 300px;
      margin: 0 auto 19px auto;
    }

    .review-carousel-row {
      display: flex;
      justify-content: center;
      align-items: stretch;
      gap: 20px;
      flex-wrap: wrap;
    }

    .review-card {
      position: relative;
      background: linear-gradient(135deg, #11abe3, #0077ab);
      border-radius: 20px;
      overflow: hidden;
      box-shadow:
        inset 0 0 10px rgba(255, 255, 255, 0.06),
        0 10px 25px rgba(0, 119, 171, 0.35),
        0 0 20px rgba(17, 171, 227, 0.4);
      color: white;
      display: flex;
      flex-direction: column;
      padding: 1.5rem;
      cursor: default;
      transition: box-shadow 0.3s ease;
      text-align: center;
      max-width: 300px;
      width: 100%;
      margin: 0 auto;
      min-height: 400px;
    }

    .review-card::before {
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
      animation: review-shine 5s infinite;
      z-index: 2;
      pointer-events: none;
    }

    @keyframes review-shine {
      0% {
        transform: translateX(-150%) rotate(25deg);
      }
      100% {
        transform: translateX(100%) rotate(25deg);
      }
    }

    .review-card:hover {
      box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
    }

    .review-name {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      z-index: 3;
      position: relative;
    }

    .review-text {
      font-size: 0.95rem;
      margin-top: 1rem;
      color: #ffff;
      z-index: 3;
      position: relative;
      white-space: pre-wrap;
      word-wrap: break-word;
      line-height: 1.5rem;
      max-height: 19rem;
      overflow-y: auto;
    }

    .review-stars {
      color: #ffd700;
      font-size: 1.2rem;
      margin-top: 0.25rem;
      z-index: 3;
      position: relative;
    }

    .review-controls {
      display: flex;
      justify-content: center;
      gap: 30px;
      margin-top: 25px;
      align-items: center;
      height: 60px;
      z-index: 3;
      position: relative;
    }

    .review-controls button {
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

    .review-controls button svg {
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

    .review-controls button:hover {
      background-color: #11abe3;
      border-color: #11abe3;
      box-shadow: 0 0 20px 8px #0077ab;
    }

    .review-controls button:hover svg {
      stroke: white;
      filter: none;
    }
  </style>
</head>
<body>

<section class="review-section">
  <div id="review-particles"></div>

  <div class="review-container">

    <h2 class="review-title">
      <span class="text-dark">Customer</span> <span style="color: #11abe3;">Reviews</span>
    </h2>

    <hr class="review-hr" />
    <p class="review-subtitle">See what our customers have to say about us.</p>

    <div id="review-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
      <div class="carousel-inner">

        @foreach ($reviews->chunk(3) as $chunkIndex => $chunk)
          <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
            <div class="review-carousel-row">

              @foreach ($chunk as $review)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                  <div class="review-card">
                    <div class="review-name">{{ $review->name }}</div>

                    <div class="review-stars" aria-label="Rating: {{ $review->rating }} out of 5">
                      @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $review->rating)
                          <i class="bi bi-star-fill"></i>
                        @else
                          <i class="bi bi-star"></i>
                        @endif
                      @endfor
                    </div>

                    <div class="review-text">{{ $review->review }}</div>
                  </div>
                </div>
              @endforeach

            </div>
          </div>
        @endforeach

      </div>

      <div class="review-controls">
        <button type="button" data-bs-target="#review-carousel" data-bs-slide="prev" aria-label="Previous">
          <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6" /></svg>
        </button>
        <button type="button" data-bs-target="#review-carousel" data-bs-slide="next" aria-label="Next">
          <svg viewBox="0 0 24 24" style="transform: rotate(180deg);"><polyline points="15 18 9 12 15 6" /></svg>
        </button>
      </div>

    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    tsParticles.load("review-particles", {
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
</script>

