<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Submit a Review - Axon Builder</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
<!-- Standard Favicons for Browsers and Google Search -->
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
<link rel="icon" type="image/x-icon" href="/favicon.ico">

  <link rel="canonical" href="https://www.axonbuilders.com.np/submit-review" />
<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

<!-- Android Icons -->
<link rel="icon" type="image/png" sizes="192x192" href="/android-chrome-192x192.png">
<link rel="icon" type="image/png" sizes="512x512" href="/android-chrome-512x512.png">

<!-- Web Manifest for PWA -->
<link rel="manifest" href="/site.webmanifest">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: #f4f7fa;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    #app-container {
      flex: 1 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1rem;
    }

    .glass-review-card {
      position: relative;
      max-width: 600px;
      width: 100%;
      background: linear-gradient(135deg, #11abe3, #0077ab);
      border-radius: 20px;
      padding: 2.5rem 3rem;
      color: white;
      overflow: hidden;
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow:
        inset 0 0 10px rgba(255, 255, 255, 0.06),
        0 10px 25px rgba(0, 119, 171, 0.35),
        0 0 20px rgba(17, 171, 227, 0.4);
      animation: fadeIn 1s ease forwards;
      z-index: 1;
    }

    .glass-review-card::before {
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
      animation: shineEffect 5s infinite linear;
      z-index: 0;
      pointer-events: none;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes shineEffect {
      0% { transform: translateX(-100%) rotate(25deg); }
      100% { transform: translateX(100%) rotate(25deg); }
    }

    .glass-review-card * {
      position: relative;
      z-index: 1;
    }

    .review-form-title {
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-align: center;
      letter-spacing: 0.05em;
    }

    label {
      font-weight: 600;
      color: white;
    }

    .text-danger {
      font-size: 0.875rem;
      margin-top: 0.25rem;
      color: white !important;
      font-weight: 700;
      text-shadow: 0 0 2px rgba(0,0,0,0.2);
    }

    .review-star-rating {
      display: flex;
      gap: 10px;
      font-size: 2.4rem;
      cursor: pointer;
      user-select: none;
      justify-content: center;
      margin-bottom: 1rem;
    }

    .review-star-rating .fa-star {
      color: #ccc;
      transition: color 0.3s ease;
    }

    .review-star-rating .fa-star.selected,
    .review-star-rating .fa-star.hovered {
      color: #ffc107;
      filter: drop-shadow(0 0 2px #ffc107);
    }

    .review-btn-submit {
      display: block;
      width: 100%;
      background: white;
      color: #0077ab;
      border-radius: 12px;
      font-weight: 700;
      padding: 0.8rem 0;
      font-size: 1.1rem;
      border: 2px solid white;
      box-shadow: 0 6px 20px rgba(255 255 255 / 0.5);
      transition: background-color 0.3s ease, color 0.3s ease;
      cursor: pointer;
    }

    .review-btn-submit:hover:enabled {
      background: #0077ab;
      color: white;
      border-color: #005f7a;
      box-shadow: 0 8px 25px rgba(0 119 171 / 0.8);
    }

    .review-btn-submit:disabled {
      background: #ccc;
      color: #666;
      border-color: #999;
      cursor: not-allowed;
      box-shadow: none;
    }

    .review-alert-success {
      background-color: #28a745;
      color: white;
      font-weight: 600;
      border-radius: 10px;
      padding: 1rem;
      margin-bottom: 1.5rem;
      text-align: center;
      box-shadow: 0 4px 15px rgba(40,167,69,0.4);
    }

    footer {
      flex-shrink: 0;
      background: #0077ab;
      color: white;
      padding: 1rem 0;
      text-align: center;
      font-weight: 600;
      box-shadow: 0 -4px 10px rgba(0, 119, 171, 0.3);
    }

    .char-count {
      margin-top: 0.3rem;
      font-size: 0.9rem;
      text-align: right;
      color: #fff;
      font-weight: 600;
      text-shadow: 0 0 2px rgba(0,0,0,0.3);
    }

    .char-count.invalid {
      color: white !important; /* red-ish for invalid */
      text-shadow: 0 0 3px rgba(125, 125, 125, 0.8);
    }
  </style>
</head>
<body>

@include('layouts.navigation')

<main id="app-container">
  <section class="glass-review-card" aria-labelledby="reviewFormTitle">
    <h1 id="reviewFormTitle" class="review-form-title">Submit Your Review</h1>

    @if(session('success'))
      <div class="review-alert-success" role="alert" id="successAlert">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('reviews.store') }}" method="POST" novalidate>
      @csrf

      <div class="mb-3">
        <label for="reviewerName">Your Name</label>
        <input type="text" id="reviewerName" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter your full name" value="{{ old('name') }}" required />
        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="reviewerEmail">Your Email</label>
        <input type="email" id="reviewerEmail" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email address" value="{{ old('email') }}" required />
        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label>Rating</label>
        <div class="review-star-rating" id="reviewStarRating" role="radiogroup" aria-label="Star Rating">
          @for ($i = 1; $i <= 5; $i++)
            <i class="fa-regular fa-star" data-value="{{ $i }}" role="radio" aria-checked="false" tabindex="{{ $i === 1 ? '0' : '-1' }}" aria-label="{{ $i }} star"></i>
          @endfor
        </div>
        <input type="hidden" name="rating" id="reviewRatingValue" value="{{ old('rating') }}">
        @error('rating') <div class="text-danger mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="reviewText">Your Review</label>
        <textarea id="reviewText" name="review" rows="5" class="form-control @error('review') is-invalid @enderror" placeholder="Write your review here..." maxlength="300" required>{{ old('review') }}</textarea>
        <div id="charCount" class="char-count">0 / 300 characters</div>
        @error('review') <div class="text-danger">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="review-btn-submit" id="submitBtn" disabled>Submit Review</button>
    </form>
  </section>
</main>

@include('layouts.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const stars = document.querySelectorAll('#reviewStarRating .fa-star');
    const ratingValue = document.getElementById('reviewRatingValue');
    let currentRating = parseInt(ratingValue.value) || 0;

    function highlightStars(rating) {
      stars.forEach((star, i) => {
        if (i < rating) {
          star.classList.add('selected', 'fa-solid');
          star.classList.remove('fa-regular');
          star.setAttribute('aria-checked', 'true');
        } else {
          star.classList.remove('selected', 'fa-solid');
          star.classList.add('fa-regular');
          star.setAttribute('aria-checked', 'false');
        }
      });
    }

    highlightStars(currentRating);

    stars.forEach(star => {
      star.addEventListener('mouseenter', () => {
        const val = parseInt(star.dataset.value);
        stars.forEach((s, i) => {
          if (i < val) {
            s.classList.add('hovered', 'fa-solid');
            s.classList.remove('fa-regular');
          } else {
            s.classList.remove('hovered', 'fa-solid');
            s.classList.add('fa-regular');
          }
        });
      });

      star.addEventListener('mouseleave', () => {
        stars.forEach(s => s.classList.remove('hovered'));
        highlightStars(currentRating);
      });

      star.addEventListener('click', () => {
        currentRating = parseInt(star.dataset.value);
        ratingValue.value = currentRating;
        highlightStars(currentRating);
      });

      star.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          star.click();
        }
      });
    });

    const successAlert = document.getElementById('successAlert');
    if (successAlert) {
      setTimeout(() => {
        successAlert.style.transition = "opacity 0.5s ease";
        successAlert.style.opacity = 0;
        setTimeout(() => successAlert.remove(), 500);
      }, 3000);
    }

    const inputs = document.querySelectorAll('input.form-control, textarea.form-control');
    inputs.forEach(input => {
      input.addEventListener('input', () => {
        if (input.classList.contains('is-invalid')) {
          input.classList.remove('is-invalid');
          const errorDiv = input.parentElement.querySelector('.text-danger');
          if (errorDiv) errorDiv.remove();
        }
      });
    });

    // --- Character count and validation for review textarea ---
    const reviewText = document.getElementById('reviewText');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');

    function validateReviewLength() {
      const length = reviewText.value.length;
      charCount.textContent = `${length} / 300 characters`;

      if(length < 150) {
        charCount.classList.add('invalid');
        charCount.textContent += ' (Minimum 150 characters required)';
        submitBtn.disabled = true;
      } else if (length > 300) {
        charCount.classList.add('invalid');
        charCount.textContent += ' (Maximum 300 characters allowed)';
        submitBtn.disabled = true;
      } else {
        charCount.classList.remove('invalid');
        submitBtn.disabled = false;
      }
    }

    // Initial validation on page load (in case old value exists)
    validateReviewLength();

    reviewText.addEventListener('input', () => {
      validateReviewLength();
      // Remove invalid styling if user corrects input
      if (reviewText.classList.contains('is-invalid')) {
        reviewText.classList.remove('is-invalid');
        const errorDiv = reviewText.parentElement.querySelector('.text-danger');
        if (errorDiv) errorDiv.remove();
      }
    });

  });
</script>
</body>
</html>
