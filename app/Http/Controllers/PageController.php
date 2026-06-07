<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Article;
use App\Models\ContactInfo;
use App\Models\ContactSubmission;
use App\Models\FooterSection;
use App\Models\HeroSlide;
use App\Models\NavbarItem;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Gallery;
use App\Models\Video;
use App\Models\Package;
use App\Models\Partner;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $data = [
            'settings' => SiteSetting::all()->pluck('value', 'key'),
            'navbarItems' => NavbarItem::active()->topLevel()->orderBy('order')->with('children')->get(),
            'heroSlides' => HeroSlide::active()->orderBy('order')->get(),
            'about' => AboutSection::active()->first(),
            'services' => Service::active()->orderBy('order')->get(),
            'portfolioItems' => PortfolioItem::active()->orderBy('order')->get(),
            'teamMembers' => TeamMember::active()->orderBy('order')->get(),
            'testimonials' => Testimonial::active()->orderBy('order')->get(),
            'packages' => Package::active()->orderBy('order')->get(),
            'partners' => Partner::active()->orderBy('order')->get(),
            'galleries' => Gallery::where('is_active', true)->orderBy('order')->get(),
            'videos' => Video::where('is_active', true)->orderBy('order')->get(),
            'articles' => Article::published()->latest('published_at')->take(6)->get(),
            'contactInfo' => ContactInfo::all()->pluck('value', 'key'),
            'socialLinks' => SocialLink::active()->orderBy('order')->get(),
            'footerSections' => FooterSection::active()->orderBy('order')->get(),
        ];

        return view('pages.home', $data);
    }

    public function articleDetail($slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->take(3)
            ->get();

        return view('pages.article-detail', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'settings' => SiteSetting::all()->pluck('value', 'key'),
            'navbarItems' => NavbarItem::active()->topLevel()->orderBy('order')->with('children')->get(),
            'socialLinks' => SocialLink::active()->orderBy('order')->get(),
            'footerSections' => FooterSection::active()->orderBy('order')->get(),
            'contactInfo' => ContactInfo::all()->pluck('value', 'key'),
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        ContactSubmission::create($validated);

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
