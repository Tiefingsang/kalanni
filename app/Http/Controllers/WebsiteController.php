<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class WebsiteController extends Controller
{
    public function __construct()
    {
        // Définit la langue en fonction de la session pour toutes les pages
        App::setLocale(session('locale', 'fr'));
    }

    public function home() {
        return view('pages.home');
    }

    public function features() {
        return view('features');
    }

    public function solutions() {
        return view('solutions');
    }

    public function download() {
        return view('download');
    }

    public function tutorials() {
        return view('tutorials');
    }

    public function documentation() {
        return view('documentation');
    }

    public function contact() {
        return view('contact');
    }

    public function about() {
        return view('about');
    }

    public function privacy() {
        return view('privacy');
    }

    public function terms() {
        return view('terms');
    }
}
