@if(Auth::check() && Auth::user()->isAdmin())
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

<style>
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f8f9fa;
    }

    .layout {
        display: flex;
        transition: margin-left 0.3s ease-in-out;
    }

    .sidebar {
        height: 100vh;
        width: 240px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #1f2937;
        padding-top: 20px;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow-y: auto;
        max-height: 100vh;
        transition: transform 0.3s ease-in-out;
    }

    .sidebar a, .sidebar .dropdown-link {
        padding: 14px 24px;
        text-decoration: none;
        font-size: 16px;
        color: #cbd5e1;
        display: flex;
       border-radius: 8px;
        align-items: center;
        justify-content: space-between;
        border-left: 4px solid transparent;
    }

    .sidebar a:hover, .sidebar .dropdown-link:hover {
        background-color: #0284c7;
        color: #ffffff;
         border-radius: 8px;
        border-left: 4px solid #11abe3;
        cursor: pointer;
    }

    .sidebar a.active {
        background-color: #0077ab;
         border-radius: 8px;
        color: #ffffff;
        border-left: 4px solid #11abe3;
    }

    .sidebar a.logout {
        margin-top: auto;
        background-color: #dc2626;
        color: white;
    }

    .sidebar a.logout:hover {
        background-color: #b91c1c;
    }

    .dropdown-container {
        display: none;
        flex-direction: column;
        padding-left: 16px;
        margin-bottom: 4px;
    }

    .dropdown-container a {
        font-size: 15px;
        padding: 10px 24px;
        color: #9ca3af;
    }

    .dropdown-container a:hover {
        background-color: #11abe3;
        color: #fff;
    }

    .dropdown-container a.active {
        background-color: #0ea5e9;
        color: white;
    }

    .sidebar .dropdown-link i {
        color: #ffffff;
        transition: transform 0.3s ease;
    }

    .notification-badge {
        background-color: red;
        color: white;
        border-radius: 50%;
        padding: 2px 8px;
        font-size: 12px;
        margin-left: 8px;
    }

    .mobile-toggle {
        display: none;
        position: fixed;
        top: 15px;
        right: 15px;
        background-color: #1f2937;
        color: white;
        border: none;
        padding: 10px 15px;
        font-size: 20px;
        z-index: 1100;
        cursor: pointer;
        border-radius: 6px;
    }

    .content {
        flex: 1;
        padding: 20px;
        transition: margin-left 0.3s ease-in-out;
    }

    /* Enable mobile toggle for specific width ranges */
    @media (min-width: 810px) and (max-width: 890px),
           (min-width: 895px) and (max-width: 910px),
           (min-width: 912px) and (max-width: 1024px),
           (max-width: 809px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .mobile-toggle {
            display: block;
        }

        .content {
            margin-left: 0 !important;
        }
    }

    @media (min-width: 1025px) {
        .sidebar {
            transform: translateX(0);
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .mobile-toggle {
            display: none;
        }

        .content.sidebar-open {
            margin-left: 240px;
        }
    }
</style>
<link rel="icon" href="{{ asset('favicon.png') }}" type="image/png" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<button class="mobile-toggle" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>

<div class="layout">
    <div class="sidebar" id="adminSidebar">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span><i class="bi bi-speedometer2"></i> Dashboard</span>
        </a>

        <div class="dropdown-link" onclick="toggleDropdown('servicesDropdown', 'servicesArrow')">
            <span><i class="bi bi-gear-fill"></i> Services</span>
            <i class="bi bi-caret-down-fill" id="servicesArrow"></i>
        </div>
        <div class="dropdown-container" id="servicesDropdown">
            <a href="{{ route('services.create') }}" class="{{ request()->routeIs('services.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Add Service
            </a>
            <a href="{{ route('services.manage') }}" class="{{ request()->routeIs('services.manage') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Manage Services
            </a>
        </div>

        <div class="dropdown-link" onclick="toggleDropdown('projectsDropdown', 'projectsArrow')">
            <span><i class="bi bi-kanban-fill"></i> Projects</span>
            <i class="bi bi-caret-down-fill" id="projectsArrow"></i>
        </div>
        <div class="dropdown-container" id="projectsDropdown">
            <a href="{{ route('admin.project.create') }}" class="{{ request()->routeIs('admin.project.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Add Project
            </a>
            <a href="{{ route('admin.project.manage') }}" class="{{ request()->routeIs('admin.project.manage') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Manage Projects
            </a>
        </div>

        <div class="dropdown-link" onclick="toggleDropdown('careersDropdown', 'careersArrow')">
            <span><i class="bi bi-briefcase-fill"></i> Careers</span>
            <i class="bi bi-caret-down-fill" id="careersArrow"></i>
        </div>
        <div class="dropdown-container" id="careersDropdown">
            <a href="{{ route('career.create') }}" class="{{ request()->routeIs('career.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Add Career
            </a>
            <a href="{{ route('career.index') }}" class="{{ request()->routeIs('career.index') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Manage Careers
            </a>
        </div>

        <div class="dropdown-link" onclick="toggleDropdown('newsletterDropdown', 'newsletterArrow')">
            <span><i class="bi bi-envelope-fill"></i> Newsletter</span>
            <i class="bi bi-caret-down-fill" id="newsletterArrow"></i>
        </div>
        <div class="dropdown-container" id="newsletterDropdown">
            <a href="{{ route('admin.newsletter.index') }}" class="{{ request()->routeIs('admin.newsletter.index') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Manage Subscribers
            </a>
            <a href="{{ route('newsletter.admin.send.form') }}" class="{{ request()->routeIs('newsletter.admin.send.form') ? 'active' : '' }}">
                <i class="bi bi-send-fill"></i> Send Newsletter
            </a>
        </div>

        <a href="{{ route('admin.contactus.show') }}" class="{{ request()->routeIs('admin.contactus.show') ? 'active' : '' }}">
            <span><i class="bi bi-chat-dots-fill"></i> Contact Us</span>
            @if(isset($unreadCount) && $unreadCount > 0)
                <span class="notification-badge">{{ $unreadCount }}</span>
            @endif
        </a>

        <div class="dropdown-link" onclick="toggleDropdown('galleryDropdown', 'galleryArrow')">
            <span><i class="bi bi-image-fill"></i> Gallery</span>
            <i class="bi bi-caret-down-fill" id="galleryArrow"></i>
        </div>
        <div class="dropdown-container" id="galleryDropdown">
            <a href="{{ route('admin.gallery.add') }}" class="{{ request()->routeIs('admin.gallery.add') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Add Gallery
            </a>
            <a href="{{ route('admin.gallery.manage') }}" class="{{ request()->routeIs('admin.gallery.manage') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Manage Gallery
            </a>
        </div>

        <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.index') ? 'active' : '' }}">
            <i class="bi bi-star-fill"></i> Reviews Management
        </a>

        <a href="{{ route('admin.site-settings.edit') }}" class="{{ request()->routeIs('admin.site-settings.edit') ? 'active' : '' }}">
            <i class="bi bi-gear-wide-connected"></i> Site Settings
        </a>

        <a href="{{ route('admin.editprofile') }}" class="{{ request()->routeIs('admin.editprofile') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Edit Profile
        </a>

        <a href="#" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <div class="content" id="dashboardContent">
        @yield('content')
    </div>
</div>


<script>
    function toggleDropdown(containerId, arrowId) {
        const dropdown = document.getElementById(containerId);
        const arrow = document.getElementById(arrowId);

        if (dropdown.style.display === 'flex') {
            dropdown.style.display = 'none';
            arrow.classList.remove('bi-caret-up-fill');
            arrow.classList.add('bi-caret-down-fill');
        } else {
            dropdown.style.display = 'flex';
            arrow.classList.remove('bi-caret-down-fill');
            arrow.classList.add('bi-caret-up-fill');
        }
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const content = document.getElementById('dashboardContent');

        sidebar.classList.toggle('active');
        content.classList.toggle('sidebar-open');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const currentRoute = "{{ Route::currentRouteName() }}";

        const dropdowns = [
            { container: 'servicesDropdown', arrow: 'servicesArrow', routes: ['services.create', 'services.manage'] },
            { container: 'projectsDropdown', arrow: 'projectsArrow', routes: ['admin.project.create', 'admin.project.manage'] },
            { container: 'careersDropdown', arrow: 'careersArrow', routes: ['career.create', 'career.index'] },
            { container: 'newsletterDropdown', arrow: 'newsletterArrow', routes: ['admin.newsletter.index', 'newsletter.admin.send.form'] },
            { container: 'galleryDropdown', arrow: 'galleryArrow', routes: ['admin.gallery.add', 'admin.gallery.manage'] }
        ];

        dropdowns.forEach(drop => {
            if (drop.routes.includes(currentRoute)) {
                const dropdown = document.getElementById(drop.container);
                const arrow = document.getElementById(drop.arrow);
                if (dropdown) dropdown.style.display = 'flex';
                if (arrow) {
                    arrow.classList.remove('bi-caret-down-fill');
                    arrow.classList.add('bi-caret-up-fill');
                }
            }
        });

        // Add margin for wide screens
        if (window.innerWidth > 1024) {
            document.getElementById('dashboardContent').classList.add('sidebar-open');
        }
    });
</script>
@else
<script>
    window.location.href = "{{ url('/') }}";
</script>
@endif
