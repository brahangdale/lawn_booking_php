<!DOCTYPE html>
<html lang="en">
   <head>
      <title>Index</title>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="{{url('/bookings/bootstrap.min.css')}}">
      <link rel="stylesheet" href="{{url('/bookings/style.css')}}">
      <!-- <script src="./files/accordion.js"></script> -->
      <script src="{{ url('/bookings/jquery.min.js') }}"></script>
      <script src="{{url('/bookings/bootstrap.js')}}"></script>
   </head>
   <body>
      <div class="bodycontainer">
         <div class="mainbox container">
            <div class="row">
               <nav class="navbarmain navbar">
                  <div class="navbar-header">
                     <button type="button" class="mt26 navbar-togglee navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                     <span class="icon-bare icon-bar"></span>
                     <span class="icon-bare icon-bar"></span>
                     <span class="icon-bare icon-bar"></span>                        
                     </button>
                     <a class="navbar-brandimg navbar-brand" href="#">
                     <img src="{{url('/bookings/img/logo.png')}}">
                     </a>
                     <a href="{{ url('/notification') }}" class="notification">
                        <span>Notification</span>
                        <span class="badge">{{ $notificationCount }}</span>
                     </a>
                  </div>
                  <div class="collapse navbar-collapse" id="myNavbar">
                     <ul class="desknavbar-nav nav navbar-nav">
                        <li class="active"><a href="{{ url('/') }}">All Booking List</a></li>
                        <li><a href="{{ url('/up_comming') }}">Comming Program</a></li>
                        <li><a href="{{ url('/past_booking') }}">Past Program</a></li>
                        <li><a class="bookentry" href="{{ url('lawn_booking') }}">New Booking Entry</a></li>
                     </ul>
                  </div>
               </nav>