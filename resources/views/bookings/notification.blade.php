@extends('bookings.layouts.main')
@section('main-container')
   <div class="content">
      <div class="min-height600 col-sm-12">
         <div class="">
            <h2 class="hthead">10 Day's Remaining</h2>
         </div>
         <div class="row">
            <div class="container">
               @foreach ($bookings as $booking )
                  <div class="col-md-12">
                     <div class="enbox">
                        <label>{{ $booking->customer_name }}</label>
                        <p>{{$booking->program_name}}</p>
                     </div>
                  </div>
               @endforeach
            </div>
         </div>
      </div>
   </div>
@endsection