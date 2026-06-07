<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactSubmission;
use App\Models\Service;
use App\Models\PortfolioItem;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\HeroSlide;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'portfolio' => PortfolioItem::count(),
            'team' => TeamMember::count(),
            'testimonials' => Testimonial::count(),
            'articles' => Article::count(),
            'hero_slides' => HeroSlide::count(),
            'unread_messages' => ContactSubmission::unread()->count(),
            'total_messages' => ContactSubmission::count(),
        ];

        $recentSubmissions = ContactSubmission::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentSubmissions'));
    }
}
