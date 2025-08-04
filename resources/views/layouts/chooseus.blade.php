
  <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    .axonChooseus-section {
      position: relative;
      min-height: 100vh;
      padding: 4rem 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      z-index: 0;
    }

    #axonParticlesCanvasChooseus {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .axonImage-card {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      transform-style: preserve-3d;
      transition: transform 0.3s ease;
      z-index: 1;
      width: 100%;
      max-width: 400px;
      height: 550px;
      background-size: cover;
      background-position: center;
    }

    .axonImage-card::before {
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
      pointer-events: none;
      animation: axonSheen 4s infinite linear;
      z-index: 2;
    }

    @keyframes axonSheen {
      0% {
        transform: translateX(-100%) rotate(25deg);
      }
      100% {
        transform: translateX(100%) rotate(25deg);
      }
    }

    .axonChoose-title {
      font-size: 2.5rem;
      font-weight: bold;
      color: #11abe3;
    }

    .axonChoose-list {
      list-style: none;
      padding-left: 0;
      margin-top: 2rem;
    }

    .axonChoose-list li {
      display: flex;
      align-items: flex-start;
      gap: 1rem;
      margin-bottom: 1.75rem;
    }

    .axonChoose-list i {
      font-size: 2rem;
      color: #11abe3;
      flex-shrink: 0;
      height: 100%;
      display: flex;
      align-items: flex-start;
      padding-top: 4px;
    }

    .axonChoose-list span {
      font-size: 1.15rem;
      color: #333;
      line-height: 1.6;
         hyphens: auto;
         text-align: justify;
    word-spacing: normal;
    }

    .axonChoose-hr {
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
    }

    @media (max-width: 768px) {
      .axonChoose-title {
        font-size: 2rem;
        text-align: center;
      }

      .axonChoose-list {
        text-align: left;
        padding: 0 1rem;
      }

      .axonImage-card {
        margin-bottom: 2rem;
        height: 300px;
      }
    }
  </style>
</head>
<body>

  <section class="axonChooseus-section">
    <canvas id="axonParticlesCanvasChooseus"></canvas>

    <div class="container">
      <div class="row align-items-center justify-content-center text-center text-lg-start g-5">

        <!-- Left: Image Card -->
        <div class="col-lg-6 d-flex justify-content-center">
          <div class="axonImage-card" id="axonImageCardChooseus"
               style="background-image: url('{{ asset('images/content3.jpg') }}');">
          </div>
        </div>

        <!-- Right: Text List -->
        <div class="col-lg-6">
          <h2 class="axonChoose-title">
  <span class="text-dark">Why Choose</span> <span style="color: #11abe3;">Axon Builder?</span>
</h2>

          <hr class="axonChoose-hr" />
          <ul class="axonChoose-list">
            <li><i class="bi bi-award-fill"></i>
              <span><strong>Excellence in Construction Delivery Across Nepal: </strong>At Axon Builder, we are committed to delivering superior construction quality with a proven track record of completing residential, commercial, and industrial projects on time and beyond client expectations across Nepal.</span>
            </li>
            <li><i class="bi bi-lightbulb-fill"></i>
              <span><strong>Transforming Your Vision Into Reality: </strong>Whether you are planning a small home or a large-scale infrastructure project, we specialize in turning your construction dreams into durable, high-quality structures that stand the test of time.</span>
            </li>
            <li><i class="bi bi-people-fill"></i>
              <span><strong>Customer-Focused Construction Solutions: </strong>Our client-centric approach ensures personalized service tailored to your specific needs. We listen carefully and adapt our construction strategies to exceed your satisfaction, making us a trusted builder in Pokhara and beyond.</span>
            </li>
            <li><i class="bi bi-shield-lock-fill"></i>
              <span><strong>Integrity and Transparency in Every Project: </strong>We maintain full transparency through clear communication at every stage of the construction process. Our ethical business practices have built trust with clients throughout Nepal.</span>
            </li>
            <li><i class="bi bi-heart-pulse-fill"></i>
              <span><strong>Strict Commitment to Safety Standards: </strong></strong>Protecting our workers, your construction site, and your investment is our priority. We follow comprehensive safety-first protocols and conduct regular audits to ensure a safe and secure building environment.</span>
            </li>
            <li><i class="bi bi-sliders2-vertical"></i>
              <span><strong>Innovative and Flexible Construction Services in Nepal: </strong>Axon Builder leverages cutting-edge construction technologies and adaptable methods to efficiently manage complex projects across Nepal, ensuring top-quality results without delays.</span>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  

  <!-- 3D Image Card Animation -->
  <script>
    const axonImageCardChooseus = document.getElementById("axonImageCardChooseus");
    let axonAutoRotateChooseus = true;

    function animateAxonImageCardChooseus() {
      if (axonAutoRotateChooseus) {
        const time = Date.now() * 0.001;
        const angleX = Math.sin(time) * 8;
        const angleY = Math.cos(time) * 8;
        axonImageCardChooseus.style.transform = `rotateX(${angleX}deg) rotateY(${angleY}deg) scale(1.05)`;
      }
      requestAnimationFrame(animateAxonImageCardChooseus);
    }

    axonImageCardChooseus.addEventListener("mousemove", (e) => {
      axonAutoRotateChooseus = false;
      const rect = axonImageCardChooseus.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      const rotateX = ((y - centerY) / centerY) * -15;
      const rotateY = ((x - centerX) / centerX) * 15;
      axonImageCardChooseus.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
    });

    axonImageCardChooseus.addEventListener("mouseleave", () => {
      axonAutoRotateChooseus = true;
    });

    animateAxonImageCardChooseus();
  </script>

  <!-- Particle Background Script -->
  <!-- Particle Background Script -->
<script>
  const axonCanvasChooseus = document.getElementById('axonParticlesCanvasChooseus');
  const axonCtxChooseus = axonCanvasChooseus.getContext('2d');
  let axonWidthChooseus, axonHeightChooseus;
  let axonParticlesChooseus = [];

  class AxonParticleChooseus {
    constructor() {
      this.reset();
    }

    reset() {
      this.x = Math.random() * axonWidthChooseus;
      this.y = Math.random() * axonHeightChooseus;
      this.size = 8 + Math.random() * 3;
      this.speedX = (Math.random() - 0.5) * 0.3;
      this.speedY = (Math.random() - 0.5) * 0.3;
      this.angle = Math.random() * Math.PI * 2;
      this.rotationSpeed = (Math.random() - 0.5) * 0.01;
      this.opacity = 0.15 + Math.random() * 0.15;
       this.color = `rgba(17, 171, 227, ${this.opacity})`;
    }

    update() {
      this.x += this.speedX;
      this.y += this.speedY;
      this.angle += this.rotationSpeed;

      // Wrap around edges
      if (this.x < -this.size) this.x = axonWidthChooseus + this.size;
      else if (this.x > axonWidthChooseus + this.size) this.x = -this.size;
      if (this.y < -this.size) this.y = axonHeightChooseus + this.size;
      else if (this.y > axonHeightChooseus + this.size) this.y = -this.size;
    }

    draw() {
      axonCtxChooseus.save();
      axonCtxChooseus.translate(this.x, this.y);
      axonCtxChooseus.rotate(this.angle);
      axonCtxChooseus.fillStyle = this.color;

      // Draw circle
      axonCtxChooseus.beginPath();
      axonCtxChooseus.arc(0, 0, this.size / 2, 0, Math.PI * 2);
      axonCtxChooseus.fill();

      axonCtxChooseus.restore();
    }
  }

  function initAxonParticlesChooseus() {
    resizeAxonCanvasChooseus();
    axonParticlesChooseus = [];
    for (let i = 0; i < 30; i++) {
      axonParticlesChooseus.push(new AxonParticleChooseus());
    }
  }

  function resizeAxonCanvasChooseus() {
    axonWidthChooseus = axonCanvasChooseus.clientWidth;
    axonHeightChooseus = axonCanvasChooseus.clientHeight;
    axonCanvasChooseus.width = axonWidthChooseus * devicePixelRatio;
    axonCanvasChooseus.height = axonHeightChooseus * devicePixelRatio;
    axonCtxChooseus.scale(devicePixelRatio, devicePixelRatio);
  }

  function animateAxonParticlesChooseus() {
    axonCtxChooseus.clearRect(0, 0, axonWidthChooseus, axonHeightChooseus);
    axonParticlesChooseus.forEach(p => {
      p.update();
      p.draw();
    });
    requestAnimationFrame(animateAxonParticlesChooseus);
  }

  window.addEventListener('resize', () => {
    resizeAxonCanvasChooseus();
    initAxonParticlesChooseus();
  });

  initAxonParticlesChooseus();
  animateAxonParticlesChooseus();
</script>


