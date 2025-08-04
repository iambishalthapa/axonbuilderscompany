<style>
@media screen and (max-width: 767.98px) {
  .logo-box{
    margin: 0px 0px 0px !important;
  }

      .footer-brand-title {
        font-size: 1.35rem;
        padding: 9px !important;
    }
}
    /* Responsive tweaks */
@media screen and (max-width: 991.98px) {


   .logo-box{
    margin: 0px 0px 0px !important;
  }

      .footer-brand-title {
        font-size: 1.35rem;
        padding: 9px !important;
    }
}
</style>
<!-- Footer Start -->
<footer class="footer-section py-5">
  <div class="container">
    <div class="row gy-4 gy-md-4 gy-lg-0">

      <!-- Left: Logo + Brand + Description -->
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center mb-3">
          <div class="logo-box bg-white p-2 rounded shadow-sm me-2">
            <img src="{{ asset('images/logo.png') }}" alt="Axon Builder Logo" height="50">
          </div>
          <h4 class="fw-bold mb-0 footer-brand-title">Axon Builders</h4>
        </div>
    <p class="footer-text" style="
    font-size: 1rem;
    color: #ffffff;
    line-height: 1.5;
    hyphens: auto;
    text-align: justify;
    word-spacing: normal;
">
  Axon Builders is a leading construction company in Nepal, delivering expert planning, quality craftsmanship, and transparent service to bring your building visions to life across Pokhara and beyond.
</p>

      </div>

      <!-- Quick Links -->
     <div class="col-lg-2 col-md-6">
  <h6 class="fw-semibold mb-3 footer-heading">Quick Links</h6>
  <ul class="list-unstyled footer-links">
    <li><a href="{{ url('/') }}" class="footer-link">Home</a></li>
    <li><a href="{{ route('aboutus') }}" class="footer-link">About Us</a></li>
    <li><a href="{{ route('career') }}" class="footer-link">Careers</a></li>
    <li><a href="{{ route('gallery.show') }}" class="footer-link">Gallery</a></li>
    <li><a href="{{ route('contact') }}" class="footer-link">Contact</a></li>
  </ul>
</div>

      <!-- Visit Us -->
      <div class="col-lg-3 col-md-6 custom-footer-col">
        <h6 class="fw-semibold mb-3 footer-heading">Visit Us</h6>
        <div class="ratio ratio-4x3 rounded overflow-hidden">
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
      </div>

      <!-- Contact Us -->
      <div class="col-lg-3 col-md-6 custom-footer-col">
        <h6 class="footer-heading">Contact Us</h6>

        <div class="d-flex align-items-start mb-2">
          <i class="bi bi-geo-alt-fill me-2"></i>
          <span class="footer-text">
            {{ $content->contact['address'] ?? 'Address not available' }}
          </span>
        </div>

        <div class="d-flex align-items-start mb-2">
          <i class="bi bi-telephone-fill me-2"></i>
          <span class="footer-text">
            {{ $content->contact['phone'] ?? 'Phone not available' }}
          </span>
        </div>

        <div class="d-flex align-items-start">
          <i class="bi bi-envelope-fill me-2"></i>
          <span class="footer-text">
            {{ $content->contact['email'] ?? 'Email not available' }}
          </span>
        </div>
      </div>

    </div>

    <!-- Bottom Line -->
    <div class="text-center pt-4 mt-4 border-top small footer-text copyright-text">
      &copy; {{ date('Y') }} Axon Builder. All rights reserved.
    </div>
  </div>
</footer>
<!-- Footer End -->
