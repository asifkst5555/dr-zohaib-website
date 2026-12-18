<?php

namespace App\Http\Controllers\Admin;

use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Procedure;
use App\Models\Testimonial;

class DashboardController extends AdminController
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'newEnquiries' => Enquiry::where('status', 'new')->count(),
            'recent' => Enquiry::latest()->take(8)->get(),
            'drafts' => Procedure::with('category')->where('is_published', false)->orderBy('service_category_id')->get(),
            'unreviewed' => Procedure::with('category')->published()->whereNull('medically_reviewed_at')->get(),
            'draftPosts' => Post::where('is_published', false)->latest()->get(),
            'pendingTestimonials' => Testimonial::where('is_approved', false)->count(),
        ]);
    }
}
