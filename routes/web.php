<?php
use App\Http\Controllers\ProjectController; 
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\DashboardController;



Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/contact', function () {
    return view('contactus');
})->name('contact');

Route::get('/about-us', function () {
    return view('aboutus');
})->name('aboutus');
Route::get('/career', function () {
    return view('career');
})->name('career');



Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');

//    Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.details');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
   
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');



Route::get('/career', [CareerController::class, 'showCareers'])->name('career');
Route::get('/career/{id}', [CareerController::class, 'show'])->name('career.show');

Route::get('/gallery', [GalleryController::class, 'showGallery'])->name('gallery.show');


// Frontend Newsletter
Route::post('/newsletter/subscribe', [\App\Http\Controllers\NewsletterSubscriptionController::class, 'subscribe'])->name('newsletter.subscribe');

Route::get('/newsletter/unsubscribe/{email}', [NewsletterSubscriptionController::class, 'unsubscribe'])->name('newsletter.unsubscribe');



Route::view('/submit-review', 'reviews.submit')->name('reviews.submit');
Route::post('/submit-review', [ReviewController::class, 'store'])->name('reviews.store');
// Public route to view approved reviews
Route::get('/reviews', [ReviewController::class, 'showReviews'])->name('reviews.show');




// Remove from guest middleware group and place in auth group
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    

    Route::post('/services', [ServiceController::class, 'store'])->name('services.store'); // also add store route here
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    


    Route::get('/admin/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::get('/admin/services/manage', [ServiceController::class, 'manageServices'])->name('services.manage');
    Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::get('/admin/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/admin/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');


    Route::get('/admin/contact-us', [ContactController::class, 'showContacts'])->name('admin.contactus.show');
    Route::delete('/admin/contact-us/delete', [ContactController::class, 'bulkDelete'])->name('admin.contactus.bulkdelete');
    Route::post('/admin/contactus/mark-read/{id}', [ContactController::class, 'markAsRead'])->name('admin.contactus.markread');


    Route::prefix('admin/project')->group(function () {
        Route::get('/add', [ProjectController::class, 'create'])->name('admin.project.create');
        Route::post('/store', [ProjectController::class, 'store'])->name('admin.project.store');
        Route::get('/manage', [ProjectController::class, 'manage'])->name('admin.project.manage'); 
       Route::resource('projects', ProjectController::class, ['as' => 'admin.project']);


    });


    Route::get('/admin/project/{id}/edit', [ProjectController::class, 'edit'])->name('admin.project.edit');
    Route::post('/admin/project/{id}/update', [ProjectController::class, 'update'])->name('admin.project.update');


    Route::prefix('admin/career')->middleware(['auth'])->group(function() {
        Route::get('/add', [CareerController::class, 'create'])->name('career.create');
        Route::post('/store', [CareerController::class, 'store'])->name('career.store');
        Route::get('/manage', [CareerController::class, 'index'])->name('career.index');
        Route::get('/edit/{id}', [CareerController::class, 'edit'])->name('career.edit');
        Route::get('/admin/career', [CareerController::class, 'index'])->name('career.index');
    Route::put('/update/{id}', [CareerController::class, 'update'])->name('career.update');

        Route::post('/delete', [CareerController::class, 'destroy'])->name('career.destroy');
    });

    Route::prefix('admin')->group(function () {
        Route::get('/newsletter', [NewsletterSubscriptionController::class, 'index'])->name('admin.newsletter.index');
        Route::delete('/newsletter/{id}', [NewsletterSubscriptionController::class, 'destroy'])->name('admin.newsletter.destroy');
        Route::get('/newsletter/export', [NewsletterSubscriptionController::class, 'export'])->name('admin.newsletter.export');
    });

    // Show the form to send newsletter
    Route::get('/admin/newsletter/send', [NewsletterSubscriptionController::class, 'showSendForm'])->name('newsletter.admin.send.form');

    // Handle sending newsletter
    Route::post('/admin/newsletter/send', [NewsletterSubscriptionController::class, 'sendNewsletter'])->name('newsletter.admin.send');
    
    Route::get('/admin/newsletter/cleanup', [NewsletterSubscriptionController::class, 'cleanOldPosters']);
    Route::prefix('admin/gallery')->middleware(['auth'])->group(function() {
        Route::get('/add', [GalleryController::class, 'addGallery'])->name('admin.gallery.add');
        Route::post('/store', [GalleryController::class, 'storeGallery'])->name('admin.gallery.store');
        Route::get('/manage', [GalleryController::class, 'manageGallery'])->name('admin.gallery.manage');
    Route::post('admin/gallery/delete-images', [GalleryController::class, 'deleteImages'])->name('admin.gallery.deleteImages');


        // Add this new route here:
        Route::post('/category/store', [GalleryController::class, 'storeCategory'])->name('admin.category.store');
    });

    Route::delete('/admin/gallery/category/{id}', [GalleryController::class, 'deleteCategory'])->name('admin.gallery.deleteCategory');

    Route::delete('/admin/gallery/delete-categories', [GalleryController::class, 'deleteCategories'])
        ->name('admin.gallery.deleteCategories');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
       Route::post('/reviews/approve/{id}', [ReviewController::class, 'approve'])->name('reviews.approve');


        Route::delete('/reviews/bulkdelete', [ReviewController::class, 'bulkDelete'])->name('reviews.bulkdelete');
    });

    Route::prefix('admin')->group(function () {
        Route::get('/site-settings', [SiteContentController::class, 'edit'])->name('admin.site-settings.edit');
        Route::post('/site-settings', [SiteContentController::class, 'update'])->name('admin.site-settings.update');
    });

    Route::prefix('admin')->group(function () {
        Route::get('edit-profile', [AdminProfileController::class, 'editProfile'])->name('admin.editprofile');
        Route::post('update-profile', [AdminProfileController::class, 'updateProfile'])->name('admin.updateprofile');
        Route::get('verify-code', [AdminProfileController::class, 'showVerificationForm'])->name('admin.verify-code.form');
        Route::post('verify-code', [AdminProfileController::class, 'verifyCode'])->name('admin.verify-code.verify');
        Route::post('resend-code', [AdminProfileController::class, 'resendVerificationCode'])->name('admin.verify-code.resend');
    });

// optional if you have edit
});

Route::post('/subscribe', [NewsletterSubscriptionController::class, 'subscribe']);




require __DIR__.'/auth.php';
