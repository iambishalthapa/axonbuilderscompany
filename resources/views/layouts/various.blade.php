
<style>
body {
  font-family: 'Inter', sans-serif;
  margin: 0;
  padding: 0;
  background: #f8f9fa;
}

.section-timeline {
  background: linear-gradient(135deg, #11abe3, #0077ab);
  color: white;
  padding: 4rem 2rem;
  text-align: center;
  position: relative;
}
@font-face {
  font-family: 'BootstrapFont'; /* Use actual font family name */
  src: url('/assets/bootstrap.woff2?e348531') format('woff2');
  font-display: swap;
}

.timeline-container {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  max-width: 1100px;
  margin: 0 auto;
  position: relative;
}

.timeline-item {
  flex: 1;
  padding: 0 1rem;
  position: relative;
}

.timeline-item:not(:last-child)::after {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  width: 2px;
  height: 100%;
  background: white;
  opacity: 0.3;
}

.icon-circle {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: white;
  color: #0d6efd;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1rem;
  font-size: 28px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.timeline-title {
  font-size: 1.2rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.timeline-desc {
  font-size: 0.95rem;
  line-height: 1.5;
  opacity: 0.9;
}

@media (max-width: 768px) {
  .timeline-container {
    flex-direction: column;
    align-items: center;
  }

  .timeline-item {
    padding: 2rem 0;
    max-width: 300px;
  }

  .timeline-item:not(:last-child)::after {
    width: 80%;
    height: 2px;
    top: auto;
    bottom: 0;
    left: 10%;
    right: auto;
  }
}
</style>
</head>
<body>

<section class="section-timeline">
  <div class="timeline-container">

    <div class="timeline-item">
      <div class="icon-circle">
        🛠️
      </div>
      <div class="timeline-title">Effortless Planning</div>
      <div class="timeline-desc">
        We simplify your project journey with transparent timelines and clear milestones for your peace of mind.
      </div>
    </div>

    <div class="timeline-item">
      <div class="icon-circle">
        🔍
      </div>
      <div class="timeline-title">Transparent Process</div>
      <div class="timeline-desc">
        From cost clarity to live updates, we keep you informed at every step without hidden surprises.
      </div>
    </div>

    <div class="timeline-item">
      <div class="icon-circle">
        🏗️
      </div>
      <div class="timeline-title">Quality Construction</div>
      <div class="timeline-desc">
        Using the best materials and skilled teams, we ensure your construction meets our highest quality standards.
      </div>
    </div>

    <div class="timeline-item">
      <div class="icon-circle">
        ✅
      </div>
      <div class="timeline-title">On-Time Delivery</div>
      <div class="timeline-desc">
        We commit to delivering your project on time, helping you move into your new space without delays.
      </div>
    </div>

  </div>
</section>


