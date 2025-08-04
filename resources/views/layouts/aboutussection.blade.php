

  <style>
body {
  background-color: #f8f9fa;
  margin: 0;
  padding: 0;
}

.company-about-section {
  position: relative;
  min-height: 95vh;
  padding: 4rem 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  z-index: 0;
}

.about-corner-img {
  position: absolute;
  z-index: 5;
}

.about-top-left {
  top: 0;
  left: 0;
  width: 300px;
}

.about-bottom-left {
  bottom: 61px;
  left: 0;
  width: 367px;
}

.about-near-bottom-right {
  bottom: 60px;
  right: -52px;
  transform: translateX(55px);
  width: 285px;
}

.about-corner-img {
  opacity: 0;
  transform: scale(0.95);
  will-change: transform, opacity;
}


.stats-container {
  perspective: 1000px;
  position: relative;
  width: 100%;
  max-width: 450px;
  z-index: 10;
}

#aboutParticles {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 0;
}

.stats-info-card {
  position: relative;
  background: linear-gradient(135deg, #11abe3, #0077ab);
  border-radius: 20px;
box-shadow:
  inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);

  width: 100%;
  max-width: 450px;
  min-height:600px;
  transform-style: preserve-3d;
  transition: transform 0.3s ease, box-shadow 0.4s ease;
  overflow: hidden;
  color: white;
  z-index: 1;
  padding: 2rem 1.5rem 2.5rem;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}
.gradient-btn {
  background: linear-gradient(135deg, #11abe3, #0077ab);
  border: none;
  color: #fff !important;
  padding: 0.5rem 1.25rem;
  font-weight: 600;
  border-radius: 0.375rem;
  transition: background 0.3s ease;
  display: inline-block;
  text-align: center;
  text-decoration: none;
}

.gradient-btn:hover,
.gradient-btn:focus {
  background: linear-gradient(135deg, #0e94ca, #005f7a);
  color: #fff;
  outline: none;
}


.stats-info-card::before {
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
  animation: sheen 4s infinite linear;
  z-index: 2;
}

@keyframes sheen {
  0% { transform: translateX(-100%) rotate(25deg); }
  100% { transform: translateX(100%) rotate(25deg); }
}

.stats-info-card:hover {
  box-shadow:
    inset 0 0 20px rgba(255, 255, 255, 0.1),
    0 25px 45px rgba(0, 119, 171, 0.5),
    0 0 30px rgba(17, 171, 227, 0.6);
}


.stats-info-card h4 {
  font-size: 2rem;
}

.stats-impact-title {
  font-size: 2rem;
  margin-bottom: 1.5rem;
}

.stats-item h2 {
  font-size: 2.5rem;
  font-weight: bold;
  margin: 0;
}

.stats-item p {
  font-size: 1.3rem;
}

h2.about-title {
  font-size: 2.5rem;
}

p.about-desc {
  font-size: 1.25rem;
  text-align: justify;
  word-spacing: normal;
}

.btn-learn-more {
  font-size: 1.1rem;
  padding: 0.6rem 1.5rem;
}

.rounded {
    border-radius: var(--bs-border-radius) !important;
    margin: 0px ;
}

@media (min-width: 1000px) and  (max-width: 1200px) {
 .company-about-section {
    min-height: auto;
            padding: 8.5rem 1rem;
  }

  .stats-info-card {
            max-width: 283px;
    min-height: 490px;
    padding: 1.5rem 1rem;
  }

  .about-title,
  .stats-impact-title {
    font-size: 2.2rem;
  }

  .about-desc {
    font-size: 1.1rem;
      hyphens: auto;
      word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 2.2rem;
  }

  .stats-item p {
    font-size: 1.1rem;
  }
}

/* 900 - 1000px */
@media (min-width: 901px) and  (max-width: 1000px)  {
  .stats-info-card {
    max-width: 380px;
    min-height: 480px;
  }
   .company-about-section {
    min-height: auto;
            padding: 8.5rem 1rem;
  }


  .about-title,
  .stats-impact-title {
    font-size: 2rem;
  }

  .about-desc {
    font-size: 1.05rem;
      hyphens: auto;
      word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 2rem;
  }

  .stats-item p {
    font-size: 1rem;
  }
}

/* 800 - 900px */
@media (min-width: 801px) and (max-width: 900px) {
  .stats-info-card {
     margin-top:80px;
    max-width: 360px;
    min-height: 460px;
  }

  .about-title,
  .stats-impact-title {
    font-size: 1.9rem;
  }

  .about-desc {
    font-size: 1rem;
      hyphens: auto;
      word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 1.8rem;
  }

  .stats-item p {
    font-size: 0.95rem;
  }
}

/* 700 - 800px */
@media (min-width: 701px) and  (max-width: 800px){
  .stats-info-card {
    margin-top:50px;
    max-width: 340px;
    min-height: 440px;
  }

  .about-title,
  .stats-impact-title {
    font-size: 1.75rem;
  }

  .about-desc {
    font-size: 0.95rem;
     hyphens: auto;
    word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 1.6rem;
  }

  .stats-item p {
    font-size: 0.9rem;
  }
}

/* 600 - 700px */
@media (min-width: 601px) and (max-width: 700px) {
  .stats-info-card {
    max-width: 320px;
    min-height: 420px;
  }

  .about-title,
  .stats-impact-title {
    font-size: 1.6rem;
  }

  .about-desc {
    font-size: 0.9rem;
       hyphens: auto;
    word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 1.5rem;
  }

  .stats-item p {
    font-size: 0.85rem;
  }
}

/* 500 - 600px */
@media (min-width: 501px) and  (max-width: 600px){
  .stats-info-card {
    max-width: 290px;
    min-height: 308px;
  }

  .about-title,
  .stats-impact-title {
    font-size: 1.5rem;
  }

  .about-desc {
    font-size: 0.85rem;
       hyphens: auto;
    word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 1.4rem;
  }

  .stats-item p {
    font-size: 0.8rem;
  }
}

/* 400 - 500px */
@media (min-width: 401px) and (max-width: 500px) {
  .stats-info-card {
    max-width: 270px;
    min-height: 380px;
  }

  .about-title,
  .stats-impact-title {
    font-size: 1.35rem;
  }

  .about-desc {
    font-size: 0.8rem;
        hyphens: auto;
    word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 1.3rem;
  }

  .stats-item p {
    font-size: 0.75rem;
  }

  .btn-learn-more {
    font-size: 1rem;
    padding: 0.5rem 1rem;
  }
}

/* 300 - 400px */
@media (min-width: 300px) and (max-width: 400px) {
  .stats-info-card {
    max-width: 250px;
    min-height: 360px;
  }

  .about-title,
  .stats-impact-title {
    font-size: 1.2rem;
  }

  .about-desc {
    font-size: 0.75rem;
        hyphens: auto;
    word-spacing: normal;
  }

  .stats-item h2 {
    font-size: 1.2rem;
  }

  .stats-item p {
    font-size: 0.7rem;
  }

  .btn-learn-more {
    font-size: 0.95rem;
    padding: 0.4rem 0.9rem;
  }
}
/* 900 - 1024px */
@media (min-width: 1000px) and  (max-width: 1200px) {
  .about-top-left {
    width: 260px;
  }
  .about-bottom-left {
    width: 235px;
        bottom: 73px;
  }
  .about-near-bottom-right {
    width: 234px;
        transform: translateX(35px);
        right: -43px;
        bottom: 95px;
  }
}


@media (min-width: 901px) and  (max-width: 1000px) {
  .about-top-left {
    width: 260px;
  }
  .about-bottom-left {
    width: 235px;
               bottom: 618px;
  }
  .about-near-bottom-right {
    width: 250px;
    transform: translateX(35px);
            right: 26px;
        bottom: 100px;
  }
}

/* 800 - 900px */
@media (min-width: 801px) and (max-width: 900px) {
  .about-top-left {
    width: 220px;
  }
  .about-bottom-left {
    width: 280px;
            bottom: 611px;
  }
  .about-near-bottom-right {
           width: 259px;
        transform: translateX(25px);
        right: 12px;
        bottom: 125px;
  }
}

/* 700 - 800px */
@media (min-width: 701px) and  (max-width: 800px) {
  .about-top-left {
    width: 200px;
  }
  .about-bottom-left {
           width: 216px;
        bottom: 535px;
  }
  .about-near-bottom-right {
    width: 200px;
    transform: translateX(20px);
    right: 10px;
  }
}

/* 600 - 700px */
@media (min-width: 601px) and (max-width: 700px) {
  .about-top-left {
    width: 180px;
  }
  .about-bottom-left {
    width: 220px;
      bottom: 419px;
  }
  .about-near-bottom-right {
    width: 180px;
    transform: translateX(15px);
     right: -27px;
  }
}

/* 500 - 600px */
@media (min-width: 501px) and  (max-width: 600px) {
  .about-top-left {
    width: 160px;
  }
  .about-bottom-left {
    width: 200px;
     bottom: 419px;
  }
  .about-near-bottom-right {
    width: 160px;
    transform: translateX(10px);
    right: -27px;
  }
}

/* 400 - 500px */
@media (min-width: 401px) and (max-width: 500px) {
  .about-top-left {
    width: 140px;
  }
  .about-bottom-left {
         width: 154px;
        bottom: 451px;
  }
  .about-near-bottom-right {
    width: 140px;
    right: -27px;
    transform: translateX(5px);
  }
}

/* 300 - 400px */
@media (min-width: 300px) and (max-width: 400px){
  .about-top-left {
    width: 120px;
  }
  .about-bottom-left {
            width: 131px;
                bottom: 433px;
  }
  .about-near-bottom-right {
    width: 120px;
            right: -27px;
    transform: translateX(0px);
  }
}


  </style>
</head>
<body>

  <!-- About Section -->
  <section class="company-about-section">
    <canvas id="aboutParticles"></canvas>

    <!-- Images -->
    <img src="/images/aboutusperson1.webp" alt="Top Left" class="about-corner-img about-top-left" />

    <img src="/images/personphoto.webp" alt="Near Bottom Right" class="about-corner-img about-near-bottom-right" />

    <div class="container">
      <div class="row justify-content-center align-items-center text-center g-5">

        <!-- Left Column -->
        <div class="col-lg-6">
      <h2>
  <span class="text-dark fw-bold">Insight About</span>
  <span class="fw-bold" style="color: #11abe3;">Our Company</span>
</h2>

 <hr style="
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
" />


          <p class="about-desc mb-4">
            Axon Builders is a leading construction company based in Pokhara, proudly serving clients throughout Nepal. We specialize in residential, commercial, and infrastructure projects, delivering innovative and high-quality construction solutions. With years of expertise and a dedicated team, we are committed to building durable and sustainable structures that meet the unique needs of our customers. Whether you’re looking for the best construction company in Pokhara or a reliable partner for projects anywhere in Nepal, Axon Builders offers trusted engineering and construction services with excellence and integrity.
          </p>
          <a href="{{ route('aboutus') }}" class="btn btn-learn-more gradient-btn">Learn More</a>


        </div>

        <!-- Right Column -->
      <!-- Right Column -->
<div class="col-lg-6 d-flex justify-content-center stats-container">
  <div class="stats-info-card text-white" id="impactStatsCard">
    <h4 class="fw-bold mb-4 stats-impact-title">Our Impact</h4>

    <div class="stats-item mb-3">
      <h2 class="counter-up" data-target="{{ $content->impact_stats['clients_served'] ?? 0 }}">0</h2>
      <p>Clients Served</p>
    </div>

    <div class="stats-item mb-3">
      <h2 class="counter-up" data-target="{{ $content->impact_stats['years_experience'] ?? 0 }}">0</h2>
      <p>Years of Experience</p>
    </div>

    <div class="stats-item">
      <h2 class="counter-up" data-target="{{ $content->impact_stats['satisfaction'] ?? 0 }}">0%</h2>
      <p>Customer Satisfaction</p>
    </div>
  </div>
</div>


      </div>
    </div>
  </section>


  <!-- Counter Animation -->
  <script>
    const counters = document.querySelectorAll(".counter-up");

    counters.forEach(counter => {
      const updateCounter = () => {
        const target = +counter.getAttribute("data-target");
        const current = +counter.innerText.replace('%', '');
        const increment = target / 100;

        if (current < target) {
          counter.innerText = Math.ceil(current + increment) + (counter.dataset.target.includes('%') ? '%' : '');
          setTimeout(updateCounter, 15);
        } else {
          counter.innerText = target + (counter.dataset.target.includes('%') ? '%' : '');
        }
      };

      updateCounter();
    });
  </script>

  <!-- 3D Card Animation -->
  <script>
    const card = document.getElementById("impactStatsCard");
    let angleX = 0, angleY = 0, autoRotate = true;

    function rotateAnimation() {
      if (autoRotate) {
        const time = Date.now() * 0.001;
        angleX = Math.sin(time) * 8;
        angleY = Math.cos(time) * 8;
        card.style.transform = `rotateX(${angleX}deg) rotateY(${angleY}deg) scale(1.05)`;
      }
      requestAnimationFrame(rotateAnimation);
    }

    rotateAnimation();

    card.addEventListener("mousemove", (e) => {
      autoRotate = false;
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      const rotateX = ((y - centerY) / centerY) * -15;
      const rotateY = ((x - centerX) / centerX) * 15;
      card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
    });

    card.addEventListener("mouseleave", () => {
      autoRotate = true;
    });
  </script>

  <!-- Particle Background -->
  <script>
    const canvas = document.getElementById('aboutParticles');
    const ctx = canvas.getContext('2d');
    let width, height;
    let particles = [];

    class Particle {
      constructor() { this.reset(); }
      reset() {
        this.x = Math.random() * width;
        this.y = Math.random() * height;
        this.size = 5 + Math.random() * 10;
        this.speedX = (Math.random() - 0.5) * 0.3;
        this.speedY = (Math.random() - 0.5) * 0.3;
        this.type = Math.random() > 0.5 ? 'triangle' : 'rectangle';
        this.angle = Math.random() * Math.PI * 2;
        this.rotationSpeed = (Math.random() - 0.5) * 0.01;
      this.opacity = 0.05 + Math.random() * 0.5; // less visible
  this.color = `rgba(17, 171, 227, ${this.opacity})`;
      }
      update() {
        this.x += this.speedX;
        this.y += this.speedY;
        this.angle += this.rotationSpeed;
        if (this.x < -this.size) this.x = width + this.size;
        else if (this.x > width + this.size) this.x = -this.size;
        if (this.y < -this.size) this.y = height + this.size;
        else if (this.y > height + this.size) this.y = -this.size;
      }
      draw() {
        ctx.save();
        ctx.translate(this.x, this.y);
        ctx.rotate(this.angle);
        ctx.fillStyle = this.color;
        if (this.type === 'triangle') {
          ctx.beginPath();
          ctx.moveTo(0, -this.size / 2);
          ctx.lineTo(this.size / 2, this.size / 2);
          ctx.lineTo(-this.size / 2, this.size / 2);
          ctx.closePath();
          ctx.fill();
        } else {
          ctx.fillRect(-this.size / 2, -this.size / 2, this.size, this.size);
        }
        ctx.restore();
      }
    }

    function initParticles() {
      resizeCanvas();
      particles = [];
      for (let i = 0; i < 30; i++) {
        particles.push(new Particle());
      }
    }

    function resizeCanvas() {
      width = canvas.clientWidth;
      height = canvas.clientHeight;
      canvas.width = width * devicePixelRatio;
      canvas.height = height * devicePixelRatio;
      ctx.scale(devicePixelRatio, devicePixelRatio);
    }

    function animateParticles() {
      ctx.clearRect(0, 0, width, height);
      particles.forEach(p => {
        p.update();
        p.draw();
      });
      requestAnimationFrame(animateParticles);
    }

    window.addEventListener('resize', resizeCanvas);
    initParticles();
    animateParticles();
  </script>

  <script>
  gsap.registerPlugin(ScrollTrigger);

  const imageAnimations = [
    {
      selector: ".about-top-left",
      from: { x: -80, y: -80, rotate: -5 }
    },
    {
      selector: ".about-bottom-left",
      from: { x: -60, y: 60, rotate: -3 }
    },
    {
      selector: ".about-near-bottom-right",
      from: { x: 60, y: 60, rotate: 3 }
    }
  ];

  imageAnimations.forEach(({ selector, from }) => {
    gsap.fromTo(selector,
      {
        ...from,
        scale: 0.95,
        opacity: 0,
      },
      {
        x: 0,
        y: 0,
        rotate: 0,
        scale: 1,
        opacity: 1,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
          trigger: selector,
          start: "top 90%",   // triggers when the image is 90% into the viewport
          end: "bottom 10%",  // resets when leaving viewport
          toggleActions: "play none none reverse", // replays on scroll in/out
          scrub: false,       // instant on enter
          once: false         // allow repeating
        }
      });
  });
</script>



