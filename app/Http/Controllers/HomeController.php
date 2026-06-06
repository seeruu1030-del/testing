<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = DB::table('sliders')->orderBy('order')->get();
        $about = DB::table('about_sections')->first();
        $stats = DB::table('stats')->get();
        $features = DB::table('features')->get();
        $testimonials = DB::table('testimonials')->get();
        
        // New data for home page
        $services = DB::table('services')->limit(3)->get();
        $latestNews = DB::table('news')->orderBy('date', 'desc')->limit(3)->get();

        return view('index', compact('sliders', 'about', 'stats', 'features', 'testimonials', 'services', 'latestNews'));
    }

    public function about()
    {
        $about = DB::table('about_sections')->first();
        return view('about', compact('about'));
    }

    public function services()
    {
        $services = DB::table('services')->get();
        return view('services', compact('services'));
    }

    public function products()
    {
        $products = DB::table('products')->get();
        return view('products', compact('products'));
    }

    public function careers()
    {
        $careers = DB::table('careers')->get();
        return view('careers', compact('careers'));
    }

    public function news()
    {
        $news = DB::table('news')->orderBy('date', 'desc')->get();
        return view('news', compact('news'));
    }

    public function faq()
    {
        $faqs = DB::table('faqs')->orderBy('order')->get();
        return view('faq', compact('faqs'));
    }

    public function contact()
    {
        return view('contact');
    }
}
