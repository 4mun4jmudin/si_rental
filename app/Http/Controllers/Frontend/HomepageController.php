<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Car;
use App\Models\Type;
use App\Models\Testimonial;
use App\Models\Banner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomepageController extends Controller
{
    public function index(Request $request)
    {
   
        $cars = Car::whereIn('status', ['tersedia', '1'])->get();
        $testimonials = Testimonial::get();
        $types = Type::get(['id','nama']);
        $banner = Banner::where('is_active', 1)->first();

        return view('frontend.homepage', compact('cars','testimonials','types','banner'));
    }
}
