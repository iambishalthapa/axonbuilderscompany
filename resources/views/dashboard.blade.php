<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    

    <style>
        html, body {
            overflow-x: hidden;
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #212529;
        }

        /* Fade-in animation */
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .main-content {
            padding: 1rem 1rem;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        @media (min-width: 1025px) and (max-width: 1299px) {
            .main-content { margin-left: 250px; padding: 1.5rem 4rem; }
        }

        @media (min-width: 1300px) {
            .main-content { margin-left: 192px; padding: 0.1rem 5rem; }
        }

        .dashboard-header {
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
            background: linear-gradient(135deg, #11abe3, #0077ab);
            color: white;
            padding: 2rem 1rem;
            margin-bottom: 3rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 119, 171, 0.3);
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
            animation-delay: 0.2s;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            padding: 1.8rem 1.5rem;
            text-align: center;
            transition: transform 0.25s ease-in-out, box-shadow 0.25s ease-in-out;
            cursor: default;
            min-height: 180px;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stat-card .stat-icon {
            font-size: 3rem;
            margin-bottom: 0.8rem;
            opacity: 0.8;
        }

        .stat-card .card-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .stat-card h3 {
            font-weight: 700;
            font-size: 2.25rem;
            margin: 0;
        }

        .stat-card:nth-child(1) { animation-delay: 0.3s; }
        .stat-card:nth-child(2) { animation-delay: 0.45s; }
        .stat-card:nth-child(3) { animation-delay: 0.6s; }
        .stat-card:nth-child(4) { animation-delay: 0.75s; }
        .stat-card:nth-child(5) { animation-delay: 0.9s; }

        .data-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            width: 100%;
            animation: fadeInUp 0.8s ease forwards;
            opacity: 0;
        }

        .data-card h5 {
            font-weight: 700;
            font-size: 1.25rem;
            text-align: center;
            margin-bottom: 1.25rem;
        }

        .latest-item {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.6rem 0;
        }

        .latest-item:last-child {
            border-bottom: none;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .avatar-img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 0.75rem;
            box-shadow: 0 1px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .avatar-img:hover {
            transform: scale(1.05);
        }

        #dashboardChart {
            max-width: 100%;
            height: 240px !important;
        }

        .latest-sections {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        .latest-sections > div {
            flex: 1 1 300px;
            max-width: 360px;
        }

        @media (max-width: 767px) {
            .stat-card { min-height: 140px; padding: 1.2rem; }
            .stat-card .stat-icon { font-size: 2.5rem; }
            .dashboard-header { font-size: 1.75rem; }
            .gallery-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="main-content container mt-4">
    <div class="dashboard-header">Dashboard Overview</div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-5 justify-content-center">
        @php
            $stats = [
                ['label' => 'Services', 'value' => $totalServices, 'icon' => 'gear-fill', 'color' => 'primary'],
                ['label' => 'Projects', 'value' => $totalProjects, 'icon' => 'building', 'color' => 'success'],
                ['label' => 'Careers', 'value' => $totalCareers, 'icon' => 'briefcase-fill', 'color' => 'warning'],
                ['label' => 'Gallery Images', 'value' => $totalGalleryImages, 'icon' => 'image', 'color' => 'info'],
                ['label' => 'Subscribers', 'value' => $totalSubscribers, 'icon' => 'envelope-fill', 'color' => 'danger'],
            ];
        @endphp

        @foreach ($stats as $stat)
            <div class="col-6 col-md-4 col-lg">
                <div class="stat-card text-{{ $stat['color'] }}">
                    <i class="bi bi-{{ $stat['icon'] }} stat-icon"></i>
                    <div class="card-title">{{ $stat['label'] }}</div>
                    <h3><span class="count-up" data-target="{{ $stat['value'] ?? 0 }}">0</span></h3>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Chart -->
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="data-card">
                <h5><i class="bi bi-bar-chart-fill"></i> Content Distribution</h5>
                <canvas id="dashboardChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Latest Sections -->
    <div class="latest-sections">
        <div class="data-card">
            <h5><i class="bi bi-person-lines-fill"></i> Latest Contacts</h5>
            @forelse($latestContacts as $contact)
                <div class="latest-item">
                    <span>{{ $contact->fullname }}</span>
                    <small>{{ $contact->email }}</small>
                </div>
            @empty
                <p class="text-muted">No contacts found.</p>
            @endforelse
        </div>

        <div class="data-card">
            <h5><i class="bi bi-chat-dots-fill"></i> Latest Reviews</h5>
            @forelse($latestReviews as $review)
                <div class="latest-item flex-column align-items-start">
                    <strong class="mb-1">{{ $review->name }}</strong>
                    <div class="text-warning">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                </div>
            @empty
                <p class="text-muted">No approved reviews yet.</p>
            @endforelse
        </div>

        <div class="data-card">
            <h5><i class="bi bi-images"></i> Latest Gallery Images</h5>
            @if($latestGalleryImages->count() > 0)
                <div class="gallery-grid">
                    @foreach($latestGalleryImages->take(4) as $img)
                        <img src="{{ asset('storage/' . $img->image_path) }}" class="avatar-img" alt="Gallery Image" />
                    @endforeach
                </div>
            @else
                <p class="text-muted">No images uploaded yet.</p>
            @endif
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    function animateCountUp(el, target, duration = 2000) {
        let start = 0;
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            el.textContent = Math.floor(progress * (target - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = target;
            }
        };
        window.requestAnimationFrame(step);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.count-up');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target')) || 0;
            animateCountUp(counter, target);
        });

        const ctx = document.getElementById('dashboardChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Projects', 'Services', 'Careers', 'Reviews'],
                datasets: [{
                    label: 'Total Count',
                    data: [
                        {{ $chartData['projects'] ?? 0 }},
                        {{ $chartData['services'] ?? 0 }},
                        {{ $chartData['careers'] ?? 0 }},
                        {{ $chartData['reviews'] ?? 0 }}
                    ],
                    backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#6c757d'],
                    borderRadius: 8,
                    barPercentage: 0.6,
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
</body>
</html>
