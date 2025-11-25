@extends('bookings.layouts.main')
@section('main-container')
   <div class="content">
      <div class="min-height600 col-sm-12">
         <div class="">
            <h2 class="hthead">Past Complete Programs</h2>
         </div>
         <div class="row">
            <div class="container acbox">
               @foreach ($bookings as  $booking)
                  <div class="accordion">
                  <h3>{{ $booking->customer_name }}</h3>
                  <span class="ps">Payment Pending : ₹ {{ $booking->pending_amount }}</span>
                  <a href="{{ route('lawn_booking.delete', ['id'=> $booking->id]) }}">
                           <button style="margin: 10px;" type="submit" class="btn btn-success">Delete Entry</button>
                        </a>
               </div>
                  <div class="panel">
                  <div class="col-md-12">
                     <!-- <center>
                        <a href="{{ route('lawn_booking.delete', ['id'=> $booking->id]) }}">
                           <button style="margin: 10px;" type="submit" class="btn btn-success">Delete Entry</button>
                        </a>
                     </center> -->
                     <div class="clearfix"></div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Entry Date</label>
                           <p>{{ $booking->entry_date }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Customer Name</label>
                           <p>{{ $booking->customer_name }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Mobile Number</label>
                           <p>{{ $booking->contact_number }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Program Name</label>
                           <p>{{ $booking->program_name }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Program Start Date</label>
                           <p>{{ $booking->program_start_date }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Program End Date</label>
                           <p>{{ $booking->program_end_date }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Program Booking Rate (₹):</label>
                           <p>{{ $booking->booking_rate }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Advance Amount (₹):</label>
                           <p>{{ $booking->advance_amount }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Pending Amount (₹):</label>
                           <p>{{ $booking->pending_amount }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Provide Item's:</label>
                           <p>{{ $booking->provide_items }}</p>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="enbox">
                           <label>Customer Address:</label>
                           <p>{{ $booking->address }}</p>
                        </div>
                     </div>
                  </div>
                  </div>
               @endforeach
               <!--  -->
            </div>
         </div>
      </div>
   </div>
@endsection