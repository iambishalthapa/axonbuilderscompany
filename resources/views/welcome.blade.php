<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Axon Builders | Best Construction Company in Pokhara, Nepal</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="Axon Builders is a leading construction company in Pokhara, Nepal, offering expert building, renovation, waterproofing, and interior/exterior services.">
    <meta name="apple-mobile-web-app-title" content="Axon Builders">
    <meta name="google-site-verification" content="RrLm8iJJ4oJMojqu7kH5J7bGOu_QeiQY_86haER-sy4" />
    <meta name="keywords" content="Axon Builders, Construction Company Pokhara, Nepal Engineering, Waterproofing Pokhara, Renovation Nepal, Interior Construction, Exterior Construction,Axon Builders, Axon Builders Nepal, Axon Builders Pokhara, construction company in Nepal, construction company in Pokhara, best construction company in Pokhara, waterproofing works, innovative construction works, interior design Pokhara, exterior design Pokhara, residential construction Nepal, commercial construction company Nepal, reliable builders in Nepal, affordable construction services Nepal">
    <meta name="author" content="Axon Builders">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">

    <!-- Preconnect Hints for Performance -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="Axon Builders | Construction Experts in Pokhara, Nepal">
    <meta property="og:description" content="We build dreams in Pokhara. Expert in design, construction, renovation, and waterproofing solutions.">
    <meta property="og:image" content="https://axonbuilders.com.np/images/logo.png">
    <meta property="og:url" content="https://axonbuilders.com.np/">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Axon Builders | Construction Experts in Pokhara, Nepal">
    <meta name="twitter:description" content="Trusted construction company in Pokhara offering design, renovation, waterproofing & more.">
    <meta name="twitter:image" content="https://axonbuilders.com.np/images/logo.png">

    <!-- Local Business Schema for SEO -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ConstructionCompany",
      "name": "Axon Builders Pvt. Ltd.",
      "image": "https://axonbuilders.com.np/images/logo.png",
      "@id": "https://www.axonbuilders.com.np",
      "url": "https://www.axonbuilders.com.np",
      "telephone": "+9779802855412",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "11 New Rd",
        "addressLocality": "Pokhara",
        "addressRegion": "Gandaki",
        "postalCode": "33700",
        "addressCountry": "NP"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 28.2072,
        "longitude": 83.9856
      },
      "sameAs": [
        "https://www.facebook.com/Builderscompany/",
        "https://maps.app.goo.gl/p7bUvX2QcMMwtuW28"
      ],
      "description": "Axon Builders is a leading construction company in Pokhara, Nepal, offering expert building, renovation, waterproofing, and interior/exterior services."
    }
    </script>

<!-- ✅ Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- ✅ Bootstrap Icons CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<!-- ✅ Google Fonts CSS (with font-display: swap added) -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Titillium+Web:wght@600&display=swap" rel="stylesheet">

<!-- ✅ Preload Google Fonts (woff2) to reduce LCP time -->
<link rel="preload" href="https://fonts.gstatic.com/s/inter/v12/UcC73FwrK...woff2" as="font" type="font/woff2" crossorigin="anonymous" />

<!-- (Use actual font file path from your DevTools for best result) -->

<!-- ✅ Bootstrap JS (deferred) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

<!-- ✅ tsparticles (deferred) -->
<script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js" defer></script>

<!-- ✅ GSAP + ScrollTrigger (deferred) -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/ScrollTrigger.min.js" defer></script>


    

    <style>
  body, html {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        background-color: #fff;
    }

@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(20px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}
@keyframes fadeSlideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.side-image-left,
.side-image-right {
    animation: fadeSlideIn 1.5s ease-out forwards;
}


.welcome-heading.animate {
  animation: fadeInUp 1s ease forwards;
}

.about-text.animate {
  animation: fadeInUp 1s ease forwards;
  animation-delay: 1.2s;
}




    nav {
        position: relative;
        z-index: 1001;
    }

    .page-wrapper {
        position: relative;
        min-height: 85vh;
        padding-top: 10rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        z-index: 0;
        overflow: hidden;
    }

  #tsparticles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 2;
    pointer-events: none;
    overflow: hidden;
}



    .side-image-left,
    .side-image-right {
        position: absolute;
        top: 0;
        height: 639px;
        max-height: 663px;
        width: 30%;
        background-size: cover;
        background-position: center;
        opacity: 1;
        z-index: 1;
        pointer-events: none;
    }

    .side-image-left {
        left: 0;
        background-image: url('{{ asset("images/building-97.webp") }}');
    }

    .side-image-right {
        right: 0;
        background-image: url('{{ asset("images/building-96.webp") }}');
    }

    .welcome-heading {
        font-size: 5rem;
        font-weight: bold;
        position: relative;
        z-index: 3;
    }

    .blue-text {
        color: #11abe3;
    }

    .about-text {
        font-size: 1.25rem;
        color: #555;
        max-width: 600px;
        margin: 0 auto;
        margin-top: 0.5rem;
        position: relative;
        z-index: 3;
    }

    .animation-wrapper {
        position: relative;
        width: 600px;
        height: 300px;
        margin-top: 1rem;
        z-index: 3;
    }
.half-circle {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 600px;
    height: 150px;
    background: linear-gradient(135deg, #11abe3, #0077ab); /* FIXED */
    border-top-left-radius: 600px;
    border-top-right-radius: 600px;
    z-index: 1;
}


    .animation-wrapper img {
        position: absolute;
        bottom: 100px;
        left: 50%;
        transform: translateX(-50%);
        width: 300px;
        height: auto;
        z-index: 2;
        user-select: none;
    }

    .contact-button {
        position: absolute;
        bottom: 70px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 3;
    }

    .social-bar {
        position: fixed;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        background: linear-gradient(135deg, #11abe3, #0077ab);
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
        padding: 0.5rem 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        z-index: 1000;
        box-shadow: -2px 2px 5px rgba(0,0,0,0.2);
    }

    .social-bar a {
        color: white;
        font-size: 1.5rem;
        padding: 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        transition: background-color 0.3s, color 0.3s;
    }

    .social-bar a:hover {
        color: black;
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        text-decoration: none;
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




    /* Media Queries */
    @media (max-width: 1200px) {
        .side-image-left,
        .side-image-right {
            height: 637px;
            max-height: 1900px;
        }
    }
    @media (max-width: 820px) {
        .side-image-left,
        .side-image-right {
            height: 637px;
            max-height: 1900px;
            top: 81px !important;
        }
         .page-wrapper {
        position: relative;
        min-height: 100vh;
        padding-top: 4rem;}

    }
     @media (max-width: 912px) {
  .side-image-left {
    height: 637px;
    max-height: 1900px;
    /* Add any left-specific styles here */
  }

  .side-image-right {
    height: 637px;
    top:52px;
    max-height: 1900px;
    /* Add any right-specific styles here */
  }

  .page-wrapper {
    position: relative;
    min-height: 100vh;
    padding-top: 4rem !important;
  }
}

          @media (max-width: 375) {
        .side-image-right {
                .side-image-right {
        height: 637px;
        top: 70px;
        max-height: 1900px;
    }
        }
      

    }
      @media (max-width: 853px) {
        .side-image-left{
            height: 637px;
            max-height: 1900px;
                    top: 204px !important;
        }
         .page-wrapper {
        position: relative;
        min-height: 71vh;
        padding-top: 4rem !important;}

    }
    @media (max-width: 768px) {
    .page-wrapper {
        position: relative;
        min-height: 49vh !important;
        padding-top: 4rem !important;
    }
}
  @media (max-width: 1024px) {
    .page-wrapper {
        position: relative;
        min-height: 45vh !important;
        padding-top: 10rem !important;
    }
}
  @media (max-width: 912px) {
    .page-wrapper {
        position: relative;
        min-height: 45vh !important;
        padding-top: 4rem !important;
    }
}
@media (min-width: 430px) and (max-width: 430px) {
  /* Styles here will only apply at exactly 430px width */
  .side-image-left,
  .side-image-right {
    width: 68px !important;
    min-height: 202px !important;
    top: 103px !important;
  }
}


    @media (max-width: 768px) {
        .welcome-heading {
            font-size: 3rem;
        }

        .animation-wrapper {
            width: 100%;
        }

        .half-circle {
            width: 100%;
            border-top-left-radius: 100vw;
            border-top-right-radius: 100vw;
        }

        .animation-wrapper img {
            width: 200px;
        }
    }
</style>

</head>
<body>

    <!-- Navigation -->
    @include('layouts.navigation')
    <button id="scrollToTopBtn" title="Back to top">
    <i class="bi bi-arrow-up-short"></i>
</button>



    <!-- Page Content -->
    <div class="page-wrapper">
        <!-- Particles Background only inside page-wrapper -->
        <div id="tsparticles"></div>

        <!-- Overlayed Images -->
        <div class="side-image-left" alt="Axon Builders construction images"></div>
        <div class="side-image-right" alt="Axon Builders construction images"></div>

        <!-- Welcome Content -->
   <div class="welcome-message">
    <h1 class="welcome-heading" style="opacity:0;">
        Welcome To <span style="color: #11abe3;">Axon Builders</span>
    </h1>
    <p class="about-text" style="opacity:0;">
        Your trusted partner in construction and engineering, delivering innovative building solutions with expertise and precision.
    </p>
</div>


        <div class="animation-wrapper">
            <img src="{{ asset('images/anime1.gif') }}" alt="Animated GIF" />
            <div class="half-circle"></div>
           <a href="/#services-section" class="btn btn-light contact-button">Services</a>

        </div>
    </div>

    <!-- Social Bar -->
   <div class="social-bar" aria-label="Social Media Links">
    @php
        $social = $content->social_links ?? [];
    @endphp

    <a href="{{ $social['facebook'] ?? '#' }}" target="_blank" rel="noopener" aria-label="Facebook">
        <i class="bi bi-facebook"></i>
    </a>

    <a href="{{ $social['instagram'] ?? '#' }}" target="_blank" rel="noopener" aria-label="Instagram">
        <i class="bi bi-instagram"></i>
    </a>

    <a href="{{ $social['viber'] ?? '#' }}" target="_blank" rel="noopener" aria-label="Viber">
        <i class="bi bi-whatsapp"></i>
    </a>
</div>

       @include('layouts.aboutussection', ['content' => $content])



       <section id="services-section">
  @include('layouts.servicessection', ['services' => $services])
</section>

        @include('layouts.featureproject', [
    'cardKeys' => $cardKeys,
    'groupedProjects' => $groupedProjects,
])

        @include('layouts.chooseus')
        @include('layouts.various')
           @include('layouts.twobox')
        @include('layouts.howweworks')
         @include('layouts.showreviews')
        @include('layouts.newslettersubscription')
        @include('layouts.footer')

    <!-- tsParticles Config -->
 <script>
    document.addEventListener("DOMContentLoaded", function () {
        const wrapper = document.querySelector(".page-wrapper");
        const particlesContainer = document.getElementById("tsparticles");

        if (wrapper && particlesContainer) {
            // Set container height
            const wrapperHeight = wrapper.offsetHeight;
            particlesContainer.style.height = wrapperHeight + "px";

            // Load tsParticles
            tsParticles.load("tsparticles", {
                fullScreen: { enable: false }, // important: disable fullscreen mode
                fpsLimit: 60,
                background: {
                    color: "transparent"
                },
                particles: {
                    number: {
                        value: 60,
                        density: {
                            enable: true,
                            area: 800
                        }
                    },
                    color: {
                        value: "#11abe3"
                    },
                    shape: {
                        type: "circle"
                    },
                    opacity: {
                        value: 0.4,
                        random: true
                    },
                    size: {
                        value: 6,
                        random: true
                    },
                    move: {
                        enable: true,
                        speed: 1,
                        direction: "none",
                        outModes: {
                            default: "out"
                        }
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
                // manually resize canvas inside the container
                const canvas = container.canvas.element;
                if (canvas) {
                    canvas.style.height = wrapperHeight + "px";
                    canvas.style.width = "100%";
                }
            });
        }
    });

    // Handle window resize
    window.addEventListener('resize', () => {
        const wrapper = document.querySelector(".page-wrapper");
        const particles = document.getElementById("tsparticles");
        if (wrapper && particles) {
            const newHeight = wrapper.offsetHeight;
            particles.style.height = newHeight + "px";

            // Also resize internal canvas if it exists
            const canvas = particles.querySelector("canvas");
            if (canvas) {
                canvas.style.height = newHeight + "px";
                canvas.style.width = "100%";
            }
        }
    });
</script>
<script>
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
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const heading = document.querySelector('.welcome-heading');
    const aboutText = document.querySelector('.about-text');

    // Initially hide both
    heading.style.opacity = 0;
    aboutText.style.opacity = 0;

    function startAnimation() {
      heading.classList.add('animate');
      aboutText.classList.add('animate');
      observer.disconnect(); // stop observing once animated
    }

    // Use Intersection Observer to detect when heading is visible
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          startAnimation();
        }
      });
    }, { threshold: 0.5 }); // trigger when 50% visible

    observer.observe(heading);
  });
</script>






  
</body>
</html>
