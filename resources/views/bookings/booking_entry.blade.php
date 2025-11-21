@extends('bookings.layouts.main')
@section('main-container')
  <div class="content">
    <div class="min-height600 col-sm-12">
      <div class="">
        <h2 class="hthead">Book New Entry</h2>
      </div>
      <div class="row">
        <div class="col-md-12">
          <form action="{{ url('/') }}/lawn_booking", method="post">
            @csrf
            <div class="col-md-4 form-group">
              <label for="usr1">Entry Date :</label>
              <input type="date" name="entry_date" class="form-control"  value="{{ date('Y-m-d') }}" 
                  max="{{ date('Y-m-d') }}" id="usr1">
              <span class="text-danger">
                @error('entry_date')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-4 form-group">
              <label for="usr2">Customer Name :</label>
              <input type="text" name="customer_name" class="form-control" id="usr2">
              <span class="text-danger">
                @error('customer_name')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-4 form-group">
              <label for="usr3">Mobile Number :</label>
              <input type="number" name="contact_number"class="form-control" id="usr3">
              <span class="text-danger">
                @error('contact_number')
                {{ $message }}
                @enderror
              </span>
            </div>
            <div class="col-md-4 form-group">
              <label for="usr4">Program Name :</label>
              <input type="text" name="program_name" class="form-control" id="usr4">
              <span class="text-danger">
                @error('program_name')
                {{ $message }}
                @enderror
              </span>
            </div>
            <div class="col-md-4 form-group">
              <label for="usr6">Program Start Date :</label>
              <input type="date" name="program_start_date" class="form-control" id="usr6"  min="{{ date('Y-m-d') }}">
              <span class="text-danger">
                @error('program_start_date')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-4 form-group">
              <label for="usr7">Program End Date :</label>
              <input type="date" name="program_end_date" class="form-control" id="usr7"  min="{{ date('Y-m-d') }}">
              <span class="text-danger">
                @error('program_end_date')
                {{ $message }}
                @enderror
              </span>
            </div>


            <div class="col-md-4 form-group">
              <label for="usr5">Program Booking Rate (₹):</label>
              <input type="number" name="booking_rate" class="form-control" id="usr5">
              <span class="text-danger">
                @error('booking_rate')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-4 form-group">
              <label for="usr8">Advance Amount (₹):</label>
              <input type="number" name="advance_amount" class="form-control" id="usr8">
              <span class="text-danger">
                @error('advance_amount')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-4 form-group">
              <label for="usr9">Pending Amount (₹):</label>
              <input type="number" name="pending_amount" class="form-control" id="usr9">
              <span class="text-danger">
                @error('pending_amount')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-6 form-group">
              <label for="comment2">Provide Item's:</label>
              <textarea class="form-control"  name="provide_items" rows="4" id="comment2"></textarea>
              <span class="text-danger">
                @error('provide_items')
                {{ $message }}
                @enderror
              </span>
            </div>

            <div class="col-md-6 form-group">
              <label for="comment1">Address:</label>
              <textarea class="form-control" name="address" rows="4" id="comment1"></textarea>
              <span class="text-danger">
                @error('address')
                {{ $message }}
                @enderror
              </span>
            </div>

            <!-- <input type="date" 
       id="program_date" 
       name="program_date" 
       value="{{ date('Y-m-d') }}" 
       max="{{ date('Y-m-d') }}"> -->
            <button type="submit" style="float: right;" class="mb10 btn btn-primary">Submit</button>
            <br>

          </form>
        </div>
      </div>
      
      
    </div>
  </div>
@endsection