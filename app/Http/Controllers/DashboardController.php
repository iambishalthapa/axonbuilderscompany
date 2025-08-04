<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Project;
use App\Models\Career;
use App\Models\Contact;
use App\Models\Review;
use App\Models\GalleryImage;
use App\Models\NewsletterSubscription;

class DashboardController extends Controller
{
   public function dashboard()
{
    return view('dashboard', [
        'totalServices' => Service::count(),
        'totalProjects' => Project::count(),
        'totalCareers' => Career::count(),
        'totalGalleryImages' => GalleryImage::count(),
        'totalSubscribers' => NewsletterSubscription::count(),

        'latestContacts' => Contact::latest()->take(4)->get(),
        'latestReviews' => Review::where('is_approved', true)->latest()->take(4)->get(),

        'latestGalleryImages' => GalleryImage::latest()->take(4)->get(),  // <- Added here

        'chartData' => [
            'projects' => Project::count(),
            'services' => Service::count(),
            'careers' => Career::count(),
            'reviews' => Review::count(),
        ],
    ]);
}

}
