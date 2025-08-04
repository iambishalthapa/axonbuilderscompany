

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }
    
    

    .newssubscription-header {
      position: relative;
      max-width: 700px;
      margin: 4rem auto 2rem auto;
      padding: 0 1rem;
      text-align: center;
      z-index: 1;
    }
/* Default state: hidden and no animation */
    .newssubscription-bg-left,
    .newssubscription-bg-right {
      position: absolute;
      pointer-events: none;
      user-select: none;
      opacity: 0;
      z-index: 0;
      will-change: transform, opacity;
    }

    .newssubscription-bg-left {
      top: 150%;
      left: 0;
      width: 518px;
      transform: translate(-450px, -50%);
    }

    .newssubscription-bg-right {
      top: 146%;
      right: 0;
      width: 514px;
      transform: translate(431px, -50%);
    }

   .animate-left {
  animation: fadeScaleLeft 1.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.animate-right {
  animation: fadeScaleRight 1.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

@keyframes fadeScaleLeft {
  0% {
    opacity: 0;
    transform: translate(-450px, -50%) scale(0.8);
  }
  100% {
    opacity: 1;
    transform: translate(-450px, -50%) scale(1);
  }
}

@keyframes fadeScaleRight {
  0% {
    opacity: 0;
    transform: translate(431px, -50%) scale(0.8);
  }
  100% {
    opacity: 1;
    transform: translate(431px, -50%) scale(1);
  }
}




    .newssubscription-title {
      font-size: 2.5rem;
      font-weight: bold;
      color: #11abe3;
      margin-bottom: 10px;
      position: relative;
      z-index: 2;
    }

    .newssubscription-desc {
      font-size: 1.2rem;
      color: #555;
      max-width: 600px;
      margin: 0 auto 30px auto;
      position: relative;
      z-index: 2;
    }

    .newssubscription-hr {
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

    .newssubscription-section {
      max-width: 700px;
      margin: 0 auto 4rem auto;
      padding: 3rem 2rem;
      background: white;
      border-radius: 20px;
      position: relative;
      z-index: 1;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .newssubscription-input {
      border-radius: 50px;
      padding: 0.75rem 1.5rem;
    }

    .newssubscription-btn {
      border-radius: 50px;
      padding: 0.75rem 2rem;
      font-weight: 600;
        background: linear-gradient(135deg, #11abe3, #0077ab);
      border: none;
      color: white;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .newssubscription-btn:hover {
      transform: scale(1.05);
    }

    .newssubscription-alert {
      border-radius: 12px;
      max-width: 600px;
      margin: 1rem auto 0 auto;
      display: none;
    }

    @media (max-width: 576px) {
      .newssubscription-title {
        font-size: 2rem;
      }

      .newssubscription-desc {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <div class="newssubscription-header">
    <img src="images/tippp.png" alt="Left Decoration" class="newssubscription-bg-left" />
    <img src="images/tippp2.png" alt="Right Decoration" class="newssubscription-bg-right" />

  <h2 class="newssubscription-title">
  <span class="text-dark">Subscribe to Our</span> <span style="color: #11abe3;">Newsletter</span>
</h2>

    <hr class="newssubscription-hr" />
    <p class="newssubscription-desc">
      Discover our wide range of services tailored to meet your needs with quality and expertise.
    </p>
  </div>

  <section class="newssubscription-section">
    <form id="newssubscription-form" method="POST" action="/subscribe">
      <div class="input-group mb-3">
        <input type="email" name="email" id="newssubscription-email" class="form-control newssubscription-input" placeholder="Enter your email address" aria-label="Email" required />
        <button class="btn newssubscription-btn" type="submit">Subscribe</button>
      </div>
    </form>

    <div id="newssubscription-success" class="alert alert-success text-center newssubscription-alert" role="alert"></div>
    <div id="newssubscription-error" class="alert alert-danger text-center newssubscription-alert" role="alert"></div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const form = document.getElementById('newssubscription-form');
    const alertSuccess = document.getElementById('newssubscription-success');
    const alertError = document.getElementById('newssubscription-error');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      alertSuccess.style.display = 'none';
      alertError.style.display = 'none';

      const email = document.getElementById('newssubscription-email').value.trim();
      if (!email) {
        alertError.textContent = 'Please enter a valid email address.';
        alertError.style.display = 'block';
        return;
      }

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ email })
        });

        const data = await response.json();
        if (response.ok) {
          alertSuccess.textContent = data.message || 'Subscription successful! Thank you.';
          alertSuccess.style.display = 'block';
          form.reset();
        } else {
          alertError.textContent = data.message || 'Subscription failed. Please try again.';
          alertError.style.display = 'block';
        }
      } catch (error) {
        alertError.textContent = 'An error occurred. Please try again later.';
        alertError.style.display = 'block';
      }
    });

    document.addEventListener('DOMContentLoaded', () => {
  const leftImg = document.querySelector('.newssubscription-bg-left');
  const rightImg = document.querySelector('.newssubscription-bg-right');

  const options = {
    root: null,
    rootMargin: '0px',
    threshold: 0.1 // Trigger when 10% visible
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // Add animation classes when visible
        if (entry.target === leftImg) {
          leftImg.classList.add('animate-left');
        }
        if (entry.target === rightImg) {
          rightImg.classList.add('animate-right');
        }
      } else {
        // Remove animation classes when not visible so it can re-animate on re-entry
        if (entry.target === leftImg) {
          leftImg.classList.remove('animate-left');
        }
        if (entry.target === rightImg) {
          rightImg.classList.remove('animate-right');
        }
      }
    });
  }, options);

  observer.observe(leftImg);
  observer.observe(rightImg);
});
</script>

 
