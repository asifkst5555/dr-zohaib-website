<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TreatmentController;
use Illuminate\Support\Facades\Route;

/*
| URL hierarchy (explicit, constrained routes – no slug can collide with another level):
|   /                                       home
|   /treatments                             treatments index
|   /treatments/{category}                  service category page
|   /treatments/{category}/{procedure}      procedure page (scoped to its category)
|   /blog, /blog/{post}                     blog
|   /{page}                                 other static pages (about, contact, ...) – slug editable, reserved words blocked
*/

$slug = '[a-z0-9]+(?:-[a-z0-9]+)*';

Route::get('/', HomeController::class)->name('home');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::get('/treatments', [TreatmentController::class, 'index'])->name('treatments.index');
Route::get('/treatments/{category:slug}', [TreatmentController::class, 'category'])
    ->where('category', $slug)->name('treatments.category');
Route::get('/treatments/{category:slug}/{procedure:slug}', [TreatmentController::class, 'procedure'])
    ->where(['category' => $slug, 'procedure' => $slug])->scopeBindings()->name('treatments.procedure');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->where('post', $slug)->name('blog.show');

Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:enquiries')->name('enquiries.store');

// ---------------- Admin ----------------
Route::get('/admin/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->middleware(['guest', 'throttle:login'])->name('login.attempt');
Route::post('/admin/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('procedures', Admin\ProcedureController::class)->except('show');
    Route::resource('posts', Admin\PostController::class)->except('show');
    Route::resource('faqs', Admin\FaqController::class)->except('show');
    Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
    Route::resource('locations', Admin\LocationController::class)->except('show');
    Route::resource('redirects', Admin\RedirectController::class)->only(['index', 'store', 'destroy']);

    Route::get('pages', [Admin\PageController::class, 'index'])->name('pages.index');
    Route::get('pages/{page}/edit', [Admin\PageController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}', [Admin\PageController::class, 'update'])->name('pages.update');

    Route::get('enquiries', [Admin\EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/{enquiry}', [Admin\EnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('enquiries/{enquiry}', [Admin\EnquiryController::class, 'update'])->name('enquiries.update');
    Route::delete('enquiries/{enquiry}', [Admin\EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});

// Static pages by editable slug — must stay last.
Route::get('/{page:slug}', [PageController::class, 'show'])->where('page', $slug)->name('page.show');
