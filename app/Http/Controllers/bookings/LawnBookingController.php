<?php

namespace App\Http\Controllers\bookings;

use App\Http\Controllers\Controller;
use App\Models\LawnBooking;
use Illuminate\Http\Request;

class LawnBookingController extends Controller
{
    public function lawn_booking(){
        return view('bookings.booking_entry');
    }

    public function store(Request $request){
        $request->validate([
            'entry_date'=> 'required',
            'customer_name'=> 'required',
            'contact_number'=> 'required',
            'program_name'=> 'required',
            'program_start_date'=> 'required',
            'program_end_date'=> 'required',
            'booking_rate'=> 'required',
            'advance_amount'=> 'required',
            'pending_amount'=> 'required',
            'address'=> 'required',
        ]);

        $booking = new LawnBooking;
        $booking->entry_date = $request->entry_date;
        $booking->customer_name = $request->customer_name;
        $booking->contact_number = $request->contact_number;
        $booking->program_name = $request->program_name;
        $booking->program_start_date = $request->program_start_date;
        $booking->program_end_date = $request->program_end_date;
        $booking->booking_rate = $request->booking_rate;
        $booking->advance_amount = $request->advance_amount;
        $booking->pending_amount = $request->pending_amount;
        $booking->address = $request->address;
        $booking->provide_items = $request->provide_items;
        $booking->save();
        return redirect('/');
        // echo "<pre>";
        // print_r($request->all());
    }

    public function delete($id){
        $booking = LawnBooking::find($id);
        if (!is_null($booking)){
            $booking->delete();
            return redirect('past_booking');
        
        }
    }
}
