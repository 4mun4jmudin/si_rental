<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Car;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BookingRequest;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::whereIn('status', ['tersedia', '1']);
        
        if ($request->filled('category_id')) {
            $cars->where('type_id', $request->category_id);
        }
        
        if ($request->filled('type_id')) {
            $cars->where('type_id', $request->type_id);
        }

        if ($request->filled('penumpang')) {
            $cars->where('penumpang', '>=', $request->penumpang);
        }

        if ($request->filled('transmisi')) {
            $cars->where('transmisi', $request->transmisi);
        }

        if ($request->filled('search')) {
            $cars->where('nama_mobil', 'like', '%' . $request->search . '%');
        }
        
        $cars = $cars->get();
        $types = \App\Models\Type::all();
        return view('frontend.car.index', compact('cars', 'types'));
    }

    public function show(Car $car)
    {
        return view('frontend.car.show', compact('car'));
    }

    public function store(BookingRequest $request)
    {
        Booking::create($request->validated());

        return redirect()->back()->with([
            'message' => 'kami akan menghubungi anda secepatnya !',
            'alert-type' => 'success'
        ]);
    }
}
