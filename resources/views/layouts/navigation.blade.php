
    {{-- Vite for CSS and JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])


<nav class="navbar navbar-expand-lg custom-navbar fixed-top shadow-sm">
    <div class="container">
        <!-- Brand/logo -->
        <a class="navbar-brand fw-bold" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Brand Logo">
        </a>

        <!-- Toggler (hamburger icon) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Collapsible nav content -->
        <div class="collapse navbar-collapse justify-content-between" id="mainNavbar">
            <!-- Centered nav links -->
            <ul class="navbar-nav mx-auto gap-lg-4 nav-middle mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('aboutus') ? 'active' : '' }}" href="{{ route('aboutus') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('career') ? 'active' : '' }}" href="{{ route('career') }}">Careers</a>
                </li>
              <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('gallery.show') ? 'active' : '' }}" href="{{ route('gallery.show') }}">Gallery</a>
</li>

            </ul>

            <!-- Contact Us button -->
            <div class="d-flex justify-content-center justify-content-lg-end mt-3 mt-lg-0">
                <a href="{{ route('contact') }}" 
                   class="btn btn-outline-primary contact-btn {{ request()->is('contact') ? 'active' : '' }}">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Add padding to body to avoid overlap from fixed navbar -->
<div style="padding-top: 110px;"></div>

</body>
</html>
