@extends('layouts.app')

@section('meta')
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registration Successful | Trinova Hackathon</title>
    <link rel="icon" href="{{ asset('Assets/images/favicon.png') }}">


    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter&family=Space+Grotesk:wght@600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('Assets/css/thank.css') }}?v=1.4.0">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
@endsection

@section('content')
    <div class="card">
        <div class="icon">
            <!-- <i class="bi bi-check2"></i> -->
            <i class="bi bi-check-circle" style="font-size: 45px;"></i>
        </div>

        <h1>Registration Successful!</h1>
        <p>
            Your team has been successfully registered for <strong>Trionova Hackathon</strong>.
            We’re excited to see what you build 🚀
        </p>

        <div class="details">
            <p>Payment Status: <span>Confirmed</span></p>
            Confirmation details will be sent to your registered email.
        </div>

        <div class="actions">
            <a href="{{ asset('/Assets/Images/Trinova_Hackathon_Overview.pdf') }}" class="btn btn-outline" download>
                what your gonna do!
            </a>

            <a href="/" class="btn btn-primaryy">Back to Home</a>
            <!-- <a href="/dashboard" class="btn btn-secondary">View Details</a> -->
        </div>

        <footer>
            © 2026 Trinova Hackathon. All rights reserved.
        </footer>

    </div>
@endsection

@php
$hideFooter=true;    
@endphp

@section('scripts')
    <!-- Cashfree SDK -->
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
@endsection
