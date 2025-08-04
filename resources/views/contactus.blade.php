<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Axon Builder</title>
  <meta name="description" content="Contact Axon Builder in Pokhara, Nepal for expert construction, engineering, and project management services. Get in touch with our team for quotes, consultations, or any inquiries." />
<meta name="keywords" content="Axon Builder, contact, construction company Pokhara, engineering services Nepal, project management, building contractors, construction quotes Pokhara, construction consultation" />
<meta name="author" content="Axon Builder, Pokhara Nepal" />
<meta name="robots" content="index, follow" />
 <link rel="canonical" href="https://www.axonbuilders.com.np/contact" />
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

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.17/css/intlTelInput.css" />
  <style>
    body {
      background: #fff;
      font-family: 'Inter', sans-serif;
    }
    .contact-wrapper {
      margin-top: 20px;
      padding: 2rem 0;
    }
    .glass-contact-card {
      position: relative;
      background: linear-gradient(135deg, #11abe3, #0077ab);
      border-radius: 20px;
      overflow: hidden;
      padding: 2rem;
      box-shadow:  inset 0 0 10px rgba(255, 255, 255, 0.06),
  0 10px 25px rgba(0, 119, 171, 0.35),
  0 0 20px rgba(17, 171, 227, 0.4);
      color: #fff;
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      z-index: 1;
    }

 .custom-btn {
  background-color: white;
  color: black;
  border: 2px solid #11abe3;
  padding: 0.5rem 1.5rem;
  border-radius: 5px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.custom-btn:hover {
  background: #11abe3;
  color: white;
}

  .iti--separate-dial-code .iti__selected-flag {
    background-color: #11abe3;
    color:white !important;
}
 .iti--separate-dial-code .iti__selected-flag:hover {
    background: linear-gradient(135deg, #0e94ca, #005f7a) !important;
    color: #fff !important;
  }

  .custom-btn:hover {
    background: linear-gradient(135deg, #0e94ca, #005f7a);
    color: #fff;
  }
    .glass-contact-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background:linear-gradient(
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

    @keyframes shineEffect {
      0% { transform: translateX(-100%) rotate(25deg); }
      100% { transform: translateX(100%) rotate(25deg); }
    }

    .glass-contact-card * {
      position: relative;
      z-index: 1;
    }

    .map-container iframe {
      width: 100%;
      height: 200px;
      border-radius: 0.75rem;
      border: none;
    }

    .qr-code {
      max-width: 120px;
      border-radius: 0.5rem;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .plain-contact-card {
      background: #fff;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 5px 5px 9px 5px rgba(0, 0, 0, 0.1);
      height: 100%;
    }

    .form-floating label {
      color: #6c757d;
    }

    .form-floating input,
    .form-floating textarea {
      border-radius: 0.5rem;
    }

    .text-danger {
      font-size: 0.875rem;
    }

    small.counter {
      font-size: 0.8rem;
      color: #6c757d;
    }

    /* Success modal */
    .modal-content {
      border-radius: 1rem;
    }

    /* Style phone field */
    .iti {
      width: 100%;
    }

    .iti__flag-container {
  z-index: 3 !important;
  
}

    .phone-wrapper input {
      height: calc(3.5rem + 2px); /* Match Bootstrap floating input height */
      padding-left: 85px !important;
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

  </style>
</head>
<body>
@include('layouts.navigation')
<!-- Contact Hero Section with Rating CTA -->
<section class="contact-hero-section" style="background: linear-gradient(135deg, #11abe3, #0077ab); color: white; text-align: center; padding: 2rem 1rem 3rem; margin-top: 1rem;">
  <div class="container">
    <h1 class="display-5 fw-bold">Contact Us</h1>
    <p class="lead">We'd love to hear from you! Reach out for questions, suggestions, or just to say hello.</p>
    <div class="mt-4">
      <p class="mb-2 fs-5">Wanna rate us? We'd love your feedback.</p>
     <a href="{{ route('reviews.submit') }}" class="custom-btn" style="text-decoration: none; background-color: white; color: black; border: 2px solid #11abe3;">
  Submit Rating
</a>

    </div>
  </div>
</section>


   <button id="scrollToTopBtn" title="Back to top">
    <i class="bi bi-arrow-up-short"></i>
</button>

<div class="container contact-wrapper">
  <div class="row g-4">
    <!-- LEFT -->
    <div class="col-lg-6">
    <div class="glass-contact-card h-100">
      <h3 class="mb-3">Get in Touch</h3>
      <p class="text-light mb-4">
        We are here to assist you with all your construction, engineering, and project management needs...
      </p>
      <div class="map-container mb-4">
         <!-- Clickable overlay -->
  <a 
    href="https://www.google.com/maps/place/AXON+Builders+Pvt.Ltd/@28.2148364,83.9823323,17z/data=!3m1!4b1!4m6!3m5!1s0x399595216467c199:0xe6c92f4ade17dabc!8m2!3d28.2148364!4d83.9849072!16s%2Fg%2F11nfw46_pk?entry=ttu&g_ep=EgoyMDI1MDcyMy4wIKXMDSoASAFQAw%3D%3D" 
    target="_blank" 
    rel="noopener noreferrer" 
    style="position: absolute; inset: 0; z-index: 2; cursor: pointer;" 
    aria-label="Open AXON Builders in Google Maps"
  ></a>

  <!-- Embedded map iframe -->
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3515.7523308210475!2d83.98233227527302!3d28.21483637589534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399595216467c199%3A0xe6c92f4ade17dabc!2sAXON%20Builders%20Pvt.Ltd!5e0!3m2!1sen!2snp!4v1753456668913!5m2!1sen!2snp" 
    width="100%" 
    height="200" 
    style="border:0; border-radius: 0.75rem;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade"
  ></iframe>
      </div>
      <div class="row g-3 text-white">
        <div class="col-md-6">
          <p><i class="bi bi-geo-alt"></i> {{ $content->contact['address'] ?? 'Address not available' }}</p>
          <p><i class="bi bi-telephone"></i> {{ $content->contact['phone'] ?? 'Phone not available' }}</p>
          <p><i class="bi bi-envelope"></i> {{ $content->contact['email'] ?? 'Email not available' }}</p>
        </div>
        <!-- <div class="col-md-6 d-flex flex-column align-items-center">
          <h5 class="mb-2">Payment</h5>
          <img src="{{ asset('images/QR-Code.png') }}" alt="QR Code" class="qr-code" style="background: #fff; padding: 10px;">
        </div> -->
      </div>
         </div>
    </div>

    <!-- RIGHT -->
    <div class="col-lg-6">
      <div class="plain-contact-card h-100">
        <h3 class="mb-3">Contact Us</h3>
        <form action="{{ route('contact.submit') }}" method="POST" novalidate>
          @csrf

          <!-- Full Name -->
          <div class="form-floating mb-2">
            <input type="text" class="form-control @error('fullname') is-invalid @enderror" id="fullname" name="fullname" placeholder="Full Name" value="{{ old('fullname') }}">
            <label for="fullname">Full Name</label>
            @error('fullname')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email -->
          <div class="form-floating mb-2">
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email Address" value="{{ old('email') }}">
            <label for="email">Email Address</label>
            @error('email')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

         <!-- Phone (Styled) -->
<div class="mb-2 phone-wrapper">
  <input 
    type="tel" 
    class="form-control @error('phone') is-invalid @enderror" 
    id="phone" 
    name="phone" 
    placeholder="Enter your phone number" 
    maxlength="10" 
    value="{{ old('phone') }}"
  >
  <small id="phoneCount" class="counter d-block text-end">0/10</small>
  @error('phone')
    <div class="text-danger mt-1">{{ $message }}</div>
  @enderror
</div>

          <!-- Message -->
          <div class="form-floating mb-3 position-relative">
            <textarea
              class="form-control @error('message') is-invalid @enderror"
              name="message"
              id="message"
              style="height: 120px;"
              maxlength="500"
              oninput="updateMessageCount()"
            >{{ old('message') }}</textarea>
            <label for="message">Your Message</label>
            <small id="charCount" class="position-absolute bottom-0 end-0 p-2 text-muted">0/500</small>
            @error('message')
              <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-center">
            <button type="submit" class="custom-btn">Submit</button>
          </div>

          @if ($errors->any())
            <div class="alert alert-danger mt-3">
              Please fix the errors above and try again.
            </div>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>



@include('layouts.footer')

<!-- Success Modal -->
@if(session('success'))
<div class="modal fade" id="contactSuccessModal" tabindex="-1" aria-labelledby="contactSuccessLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <h5 class="modal-title mb-2" id="contactSuccessLabel">🎉 Thank You!</h5>
      <div class="modal-body">
        {{ session('success') }}
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endif


<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.17/js/intlTelInput.min.js"></script>
<script>
  const phoneInput = document.querySelector("#phone");
  const iti = window.intlTelInput(phoneInput, {
    separateDialCode: true,
    initialCountry: "np",
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.17/js/utils.js"
  });

  phoneInput.addEventListener("input", () => {
    const num = phoneInput.value.replace(/\D/g, "");
    document.getElementById("phoneCount").innerText = `${num.length}/10`;
  });

  function updateMessageCount() {
    const msg = document.getElementById("message").value;
    document.getElementById("charCount").innerText = `${msg.length}/500`;
  }

  @if(session('success'))
    window.addEventListener('DOMContentLoaded', function () {
      var modal = new bootstrap.Modal(document.getElementById('contactSuccessModal'));
      modal.show();
    });
  @endif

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
