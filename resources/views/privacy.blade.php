@extends('layouts.app')

  @section('meta')
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Privacy Policy • Trinova</title>
  <link rel="icon" href="{{ asset('Assets/images/favicon.png') }}">

  <!-- Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{asset('Assets/css/terms.css')}}?v=1.4.0">

  @endsection


@section('content')


  <!-- HERO -->

  <section class="banner" style="background: url('{{url('Assets/Images/privacys.jpg')}}'); background-size: cover;
    background-position: center; background-repeat: no-repeat;">
    <div class="hackathon-overlay"></div>
    <div class="hackathon-content">
      <h1>Privacy <span>Policy</span></h1>
      <p>We value your privacy and are committed to protecting the personal information you share with Trionova Technologies in connection with our courses and learning programs. </p>
    </div>
  </section>


  <!-- PRIVACY CONTENT -->
  <main class="container">

    <div class="card">

      <h1>Course Cancellation & Refund Policy </h1>

      <h2>Trionova Technologies Pvt Ltd</h2>

      <p>
        At Trionova Technologies Pvt Ltd, course enrollments, learning slots, and related educational services are considered intangible and time-bound offerings. Due to curriculum planning, instructor scheduling, and resource allocation, cancellations and refunds are limited and governed by the policy below. All refund decisions remain at the sole discretion of Trionova Technologies. 
      </p>



      <h2>Cancellation Policy </h2>

      <ul>
        <li>Once a student or batch has successfully enrolled and payment (if applicable) has been completed, the enrollment is considered confirmed. </li>
        <li>Cancellations will not be accepted after course preparation activities (such as learner confirmation, batch listings, resource allocation, or course access sharing) have begun.</li>
        <li>If a cancellation request is made before course preparation begins, Trionova may review the request and approve it at its discretion..</li>
      </ul>




      <h2>Refund Policy </h2>

      <p>Refunds will only be considered under the following circumstances: </p>

      <ul style="list-style: none">
        <li>
          <h4>1. Course Cancellation by Trionova</h4>

          <p>If the course is cancelled, postponed indefinitely, or not conducted due to reasons solely attributable to Trionova Technologies, a partial or full refund may be processed.</p>
        </li>
        <li>
          <h4> 2. Technical or Administrative Error by Trionova </h4>
          <p>If a learner is unable to access the course or participate due to a verified technical or administrative issue caused solely by Trionova, a partial refund may be considered after review. </p>
        </li>
        <li>
          <h4>3. No Refund for Learner Withdrawal </h4>
          <p>If a learner or batch chooses to withdraw after enrollment, no refund will be provided, regardless of the reason.</p>
        </li>
        <li>
          <h4>4. No Refund After Course Commencement </h4>
          <p>Once the course has started, course materials have been shared, or access credentials have been issued, refunds will not be entertained.</p>
        </li>
        <li>
          <h4>5. Third-Party or External Factors</h4>
          <p>Refunds will not be applicable for issues arising from internet failures, device incompatibility, third-party platforms, scheduling conflicts, personal commitments, or any learner-side technical limitations.</p>
        </li>
      </ul>



      <h2>Refund Request Process</h2>

      <ul>
        <li>All refund requests must be submitted in writing to info@trionova.co within 7 days of enrollment and before the course start date. </li>
        <li>Requests must include learner details, enrollment proof, and a clear explanation of the issue.</li>
        <li>Trionova will review each case, and if approved, refunds will be processed within 16–30 business days.</li>
        <li>In exceptional circumstances, partial refunds may be granted at Trionova's sole discretion.</li>
      </ul>

      <p>
        This policy ensures fair handling of participant concerns while protecting the planning, resources, and
        operational efforts involved in organizing the hackathon.</p>

    </div>


  </main>

@endsection
