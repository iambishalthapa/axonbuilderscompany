
 

  <style>
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #e0e0e0;
    }

    h2 {
      text-align: center;
      margin: 3rem 0 2rem;
     
    }
    .timeline-section{
      background-color:#FFFF;
        position: relative; /* <-- Add this */
  overflow: hidden;    /* optional */
    }

    .timeline {
      position: relative;
      max-width: 1000px;
      margin: auto;
      padding: 4rem 0;
      border-radius: 16px;
       background: linear-gradient(135deg, #11abe3, #0077ab);
      box-shadow:  inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);

      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      overflow: hidden;
    }

    .timeline::after {
      content: "";
      position: absolute;
      top: 0;
      left: -75%;
      width: 150%;
      height: 100%;
      background: linear-gradient(45deg, rgba(255, 255, 255, 0.2) 0%, transparent 80%);
      animation: shine 5s infinite;
      z-index: 1;
      pointer-events: none;
    }

    @keyframes shine {
      0% { left: -75%; }
      100% { left: 100%; }
    }

    .timeline::before {
      content: '';
      position: absolute;
      width: 4px;
      background-color: #0077ab;
      top: 0;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
    }

    .timeline-step {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      position: relative;
      width: 100%;
      padding: 3rem 0;
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.6s ease, transform 0.6s ease;
      z-index: 3;
    }

    .timeline-step.show {
      opacity: 1;
      transform: translateY(0);
    }

    .timeline-step:nth-child(even) {
      flex-direction: row-reverse;
    }

    .timeline-step .content {
      background: white;
      padding: 1.5rem 1.75rem;
      border-radius: 10px;
      box-shadow:   inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      width: 45%;
      position: relative;
      z-index: 4;
      display: flex;
      gap: 1.25rem;
      align-items: center;
    }

    .timeline-step .content::before {
      content: "";
      position: absolute;
      top: 20px;
      width: 0;
      height: 0;
      border-style: solid;
    }

    .timeline-step:nth-child(odd) .content::before {
      right: -10px;
      border-width: 10px 0 10px 10px;
      border-color: transparent transparent transparent white;
    }

    .timeline-step:nth-child(even) .content::before {
      left: -10px;
      border-width: 10px 10px 10px 0;
      border-color: transparent white transparent transparent;
    }

    .timeline-step .step-circle {
      position: absolute;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      width: 48px;
      height: 48px;
      background-color: #11abe3;
      color: #fff;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 5;
      box-shadow: 0 0 0 4px #f8f9fa;
      transition: background-color 0.4s ease, transform 0.4s ease;
    }

    .timeline-step.show .step-circle {
      background-color:  #0077ab; 
      transform: translateX(-50%) scale(1.05);
    }

    .step-image {
      width: 160px;
      height: auto;
      border-radius: 8px;
      flex-shrink: 0;
    }

    .text-block {
      flex: 1;
    }

    .step-title {
      color: #11abe3;
      font-weight: 600;
      font-size: 1.15rem;
      margin-bottom: 0.4rem;
    }

    .step-desc {
          font-size: 0.8rem;
      color: #555;
      line-height: 1.5;
         hyphens: auto;
         text-align: justify;
    word-spacing: normal;
    }
  #workParticlesCanvas {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 0;
  display: block;
}


    @media screen and (max-width: 768px) {
      .timeline::before {
        left: 8px;
      }

      .timeline-step {
        flex-direction: column !important;
        align-items: flex-start;
        padding-left: 2rem;
        padding-right: 1rem;
      }

      .timeline-step .content {
        flex-direction: column;
        width: 100%;
        text-align: left;
      }

      .timeline-step .step-circle {
        left: 8px;
        transform: translateX(0);
      }

      .timeline-step .content::before {
        left: -10px !important;
        border-width: 10px 10px 10px 0 !important;
        border-color: transparent white transparent transparent !important;
      }

      .timeline-step.show .step-circle {
        transform: scale(1.05);
      }

      .step-image {
        margin-bottom: 1rem;
      }
    }
  </style>
</head>
<body>



<!-- Timeline Section Wrapper -->
<section class="timeline-section">
    <div id="workParticlesCanvas"></div>
<h2 class="mt-5 mb-4">
  <span class="text-dark" style="font-weight: bold;">How We</span> <span  style="color: #11abe3;">Work</span>
</h2>

 <hr class="axon-servicesection-hr" />
  <div class="timeline">

   <!-- Step 1 -->
<div class="timeline-step">
  <div class="step-circle">01</div>
  <div class="content">
    <img src="images/consultant.png" alt="Consult" class="step-image">
    <div class="text-block">
      <div class="step-title">Consulting</div>
      <div class="step-desc">
        Meet our experts to discuss your vision, goals, and needs. We analyze the feasibility and guide you on land use and project direction.
      </div>
    </div>
  </div>
</div>

<!-- Step 2 -->
<div class="timeline-step">
  <div class="step-circle">02</div>
  <div class="content">
    <img src="images/planning.png" alt="Planning" class="step-image">
    <div class="text-block">
      <div class="step-title">Planning, Designing & Estimation</div>
      <div class="step-desc">
        Our team prepares detailed designs, construction plans, and a clear cost estimation to ensure transparency and clarity.
      </div>
    </div>
  </div>
</div>

<!-- Step 3 -->
<div class="timeline-step">
  <div class="step-circle">03</div>
  <div class="content">
    <img src="images/legalprocessing.png" alt="Legal" class="step-image">
    <div class="text-block">
      <div class="step-title">Legal Processing</div>
      <div class="step-desc">
        We assist in obtaining all necessary approvals, permits, and legal documentation to ensure your project complies with regulations.
      </div>
    </div>
  </div>
</div>

<!-- Step 4 -->
<div class="timeline-step">
  <div class="step-circle">04</div>
  <div class="content">
    <img src="images/contract.png" alt="Contract" class="step-image">
    <div class="text-block">
      <div class="step-title">Contract Agreement</div>
      <div class="step-desc">
        We enter into a clear and detailed contract covering timelines, costs, deliverables, and responsibilities.
      </div>
    </div>
  </div>
</div>

<!-- Step 5 -->
<div class="timeline-step">
  <div class="step-circle">05</div>
  <div class="content">
    <img src="images/construction.png" alt="Construction" class="step-image">
    <div class="text-block">
      <div class="step-title">Construction</div>
      <div class="step-desc">
        Execution begins with our skilled workforce and quality materials, keeping you updated throughout the build phase.
      </div>
    </div>
  </div>
</div>

<!-- Step 6 -->
<div class="timeline-step">
  <div class="step-circle">06</div>
  <div class="content">
    <img src="images/comission.png" alt="Commission" class="step-image">
    <div class="text-block">
      <div class="step-title">Project Handover</div>
      <div class="step-desc">
        After a final quality check, we hand over the completed project, ensuring it’s ready for occupancy and meets expectations.
      </div>
    </div>
  </div>
</div>

</section>

<script>
  const steps = document.querySelectorAll('.timeline-step');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
      } else {
        entry.target.classList.remove('show');
      }
    });
  }, {
    threshold: 0.4
  });

  steps.forEach(step => observer.observe(step));
</script>

<script>
 document.addEventListener("DOMContentLoaded", function () {
  const wrapper = document.querySelector(".timeline-section");
  const particlesContainer = document.getElementById("workParticlesCanvas");

  if (wrapper && particlesContainer) {
    const wrapperHeight = wrapper.offsetHeight;
    particlesContainer.style.height = wrapperHeight + "px";

    tsParticles.load("workParticlesCanvas", {
      fullScreen: { enable: false }, // disables fullscreen mode, so it stays inside container
      fpsLimit: 60,
      background: { color: "transparent" },
   particles: {
  number: {
    value: 19,
    density: {
      enable: true,
      area: 800
    }
  },
  color: { value: "#11abe3" },
  shape: { type: ["triangle", "square"] },  // multiple shapes
  opacity: {
    value: 0.4,
    random: true
  },
size: {
  value: 8,
  random: false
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
          onHover: {
            enable: true,
            mode: "repulse"
          },
          resize: true
        },
        modes: {
          repulse: {
            distance: 80,
            duration: 0.4
          }
        }
      },
      detectRetina: true
    }).then((container) => {
      // Adjust canvas size
      const canvas = container.canvas.element;
      if (canvas) {
        canvas.style.height = wrapperHeight + "px";
        canvas.style.width = "100%";
      }
    });
  }
});

// Update height on window resize
window.addEventListener('resize', () => {
  const wrapper = document.querySelector(".timeline-section");
  const particles = document.getElementById("workParticlesCanvas");
  if (wrapper && particles) {
    const newHeight = wrapper.offsetHeight;
    particles.style.height = newHeight + "px";

    const canvas = particles.querySelector("canvas");
    if (canvas) {
      canvas.style.height = newHeight + "px";
      canvas.style.width = "100%";
    }
  }
});

</script>


