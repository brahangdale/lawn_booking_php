<?php

namespace App\Http\Controllers\bookings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LawnBooking;

class HomeController extends Controller
{
    public function index(){
        $bookings = LawnBooking::all();
        $count = LawnBooking::after10Days()->count();
        $data = compact('bookings', 'count');
        return view('bookings.index')->with($data);
    }

    public function up_comming(){
        $bookings = LawnBooking::where('program_start_date', '>=', date('Y-m-d'))
                   ->orderBy('program_start_date', 'asc')
                   ->get();
        $data = compact('bookings');
        return view('bookings.up_comming')->with($data);
    }

    public function past_booking(){
        $bookings = LawnBooking::where('program_end_date', '<', date('Y-m-d'))->get();
        $data = compact('bookings');
        return  view('bookings.past_booking')->with($data);
    }
     public function notification(){
        $bookings = LawnBooking::after10Days()->get();
        $data = compact('bookings');
        return  view('bookings.notification')->with($data);
    }
}
